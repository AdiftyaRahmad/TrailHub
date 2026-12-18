import 'package:flutter/material.dart';
import 'package:mobile_scanner/mobile_scanner.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import 'login_screen.dart';

class ScannerScreen extends StatefulWidget {
  const ScannerScreen({Key? key}) : super(key: key);

  @override
  State<ScannerScreen> createState() => _ScannerScreenState();
}

class _ScannerScreenState extends State<ScannerScreen> {
  final MobileScannerController controller = MobileScannerController();
  final TextEditingController _manualInputController = TextEditingController();
  bool _isProcessing = false;
  String _officerName = 'Petugas';
  String _baseUrl = 'http://10.0.2.2:8000';

  @override
  void initState() {
    super.initState();
    _loadOfficerInfo();
  }

  Future<void> _loadOfficerInfo() async {
    final prefs = await SharedPreferences.getInstance();
    setState(() {
      _officerName = prefs.getString('officer_name') ?? 'Petugas Lapangan';
      _baseUrl = prefs.getString('base_url') ?? 'http://10.0.2.2:8000';
    });
  }

  Future<void> _processCheckIn(String qrCode) async {
    if (_isProcessing || qrCode.trim().isEmpty) return;
    
    setState(() {
      _isProcessing = true;
    });

    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      final baseUrl = prefs.getString('base_url') ?? _baseUrl;

      final url = Uri.parse('$baseUrl/api/organizer/check-in');
      
      final response = await http.post(
        url,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'Authorization': 'Bearer $token',
        },
        body: jsonEncode({'qr_code': qrCode.trim()}),
      ).timeout(const Duration(seconds: 8));

      Map<String, dynamic> data = {};
      try {
        data = jsonDecode(response.body) as Map<String, dynamic>;
      } catch (_) {
        data = {};
      }

      if (response.statusCode == 401) {
        await prefs.remove('token');
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: const Text('Sesi login berakhir. Silakan login kembali.'),
            backgroundColor: Colors.red.shade700,
          ),
        );
        Navigator.of(context).pushReplacement(
          MaterialPageRoute(builder: (_) => const LoginScreen()),
        );
        return;
      }

      if (response.statusCode == 200) {
        _showResultDialog(
          title: '✓ CHECK-IN SUKSES',
          message: data['message'] ?? 'Tiket Valid!',
          isSuccess: true,
          color: const Color(0xFF003325),
          data: data['data'],
        );
      } else {
        _showResultDialog(
          title: '✕ CHECK-IN GAGAL',
          message: data['message'] ?? 'Tiket tidak valid atau sudah digunakan.',
          isSuccess: false,
          color: Colors.red.shade700,
          data: data['data'],
        );
      }
    } catch (e) {
      _showResultDialog(
        title: '✕ KONEKSI ERROR',
        message: 'Gagal menghubungi server. Pastikan koneksi internet terhubung.',
        isSuccess: false,
        color: Colors.red.shade700,
        data: null,
      );
    }
  }

  void _showResultDialog({
    required String title,
    required String message,
    required bool isSuccess,
    required Color color,
    Map<String, dynamic>? data,
  }) {
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (context) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Row(
          children: [
            Icon(
              isSuccess ? Icons.check_circle : Icons.cancel,
              color: color,
              size: 28,
            ),
            const SizedBox(width: 8),
            Expanded(
              child: Text(
                title,
                style: TextStyle(color: color, fontWeight: FontWeight.w900, fontSize: 18),
              ),
            ),
          ],
        ),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              message,
              style: const TextStyle(fontSize: 14, fontWeight: FontWeight.bold, color: Color(0xFF151c27)),
            ),
            if (data != null) ...[
              const Divider(height: 24),
              _buildDetailRow('Peserta', data['peserta'] ?? '-'),
              _buildDetailRow('Event', data['event'] ?? '-'),
              _buildDetailRow('Kategori', data['kategori'] ?? '-'),
              _buildDetailRow('Kode Tiket', data['kode_tiket'] ?? '-'),
              const SizedBox(height: 8),
              Container(
                width: double.infinity,
                padding: const EdgeInsets.all(10),
                decoration: BoxDecoration(
                  color: const Color(0xFFEBF5EF),
                  borderRadius: BorderRadius.circular(8),
                  border: Border.all(color: const Color(0xFFCDE0D5)),
                ),
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    const Text('Status Tiket:', style: TextStyle(fontSize: 12, fontWeight: FontWeight.bold)),
                    Text(
                      data['status_tiket'] ?? 'CHECKED-IN',
                      style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w800, color: Color(0xFF164a3a)),
                    ),
                  ],
                ),
              ),
            ]
          ],
        ),
        actions: [
          SizedBox(
            width: double.infinity,
            child: ElevatedButton(
              onPressed: () {
                Navigator.pop(context);
                setState(() {
                  _isProcessing = false;
                  _manualInputController.clear();
                });
              },
              style: ElevatedButton.styleFrom(
                backgroundColor: isSuccess ? const Color(0xFF164a3a) : Colors.red.shade700,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
              ),
              child: const Text('SCAN TIKET BERIKUTNYA', style: TextStyle(fontWeight: FontWeight.bold)),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 3.0),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 80,
            child: Text('$label:', style: const TextStyle(fontSize: 12, color: Colors.black54, fontWeight: FontWeight.w600)),
          ),
          Expanded(
            child: Text(value, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.bold, color: Color(0xFF151c27))),
          ),
        ],
      ),
    );
  }

  void _showManualInputDialog() {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Input Manual Kode Tiket', style: TextStyle(fontWeight: FontWeight.bold)),
        content: TextField(
          controller: _manualInputController,
          decoration: const InputDecoration(
            hintText: 'Contoh: TIX-ABC123XYZ atau Token QR',
            border: OutlineInputBorder(),
          ),
          autofocus: true,
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Batal'),
          ),
          ElevatedButton(
            onPressed: () {
              final code = _manualInputController.text.trim();
              Navigator.pop(context);
              if (code.isNotEmpty) {
                _processCheckIn(code);
              }
            },
            style: ElevatedButton.styleFrom(backgroundColor: const Color(0xFF164a3a), foregroundColor: Colors.white),
            child: const Text('SUBMIT'),
          ),
        ],
      ),
    );
  }

  Future<void> _logout() async {
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');
    if (!mounted) return;
    Navigator.of(context).pushReplacement(
      MaterialPageRoute(builder: (_) => const LoginScreen())
    );
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.black,
      appBar: AppBar(
        backgroundColor: const Color(0xFF003325),
        foregroundColor: Colors.white,
        title: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('TRAILHUB Scanner', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: Color(0xFF6EE7B7))),
            Text('Petugas: $_officerName', style: const TextStyle(fontSize: 11, color: Colors.white70)),
          ],
        ),
        actions: [
          IconButton(
            icon: const Icon(Icons.keyboard_alt_outlined),
            tooltip: 'Input Manual Tiket',
            onPressed: _showManualInputDialog,
          ),
          IconButton(
            icon: const Icon(Icons.flash_on),
            tooltip: 'Senter Camera',
            onPressed: () => controller.toggleTorch(),
          ),
          IconButton(
            icon: const Icon(Icons.logout),
            tooltip: 'Logout Petugas',
            onPressed: _logout,
          )
        ],
      ),
      body: Stack(
        children: [
          MobileScanner(
            controller: controller,
            onDetect: (capture) {
              final List<Barcode> barcodes = capture.barcodes;
              if (barcodes.isNotEmpty) {
                final String? rawValue = barcodes.first.rawValue;
                if (rawValue != null && !_isProcessing) {
                  _processCheckIn(rawValue);
                }
              }
            },
          ),
          
          // Scanner Overlay Frame
          Center(
            child: Container(
              width: 260,
              height: 260,
              decoration: BoxDecoration(
                border: Border.all(color: const Color(0xFF10B981), width: 3),
                borderRadius: BorderRadius.circular(20),
                boxShadow: [
                  BoxShadow(
                    color: const Color(0xFF10B981).withOpacity(0.3),
                    blurRadius: 20,
                    spreadRadius: 2,
                  )
                ],
              ),
            ),
          ),

          // Bottom Instruction Bar
          Positioned(
            bottom: 24,
            left: 24,
            right: 24,
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
              decoration: BoxDecoration(
                color: Colors.black.withOpacity(0.8),
                borderRadius: BorderRadius.circular(30),
                border: Border.all(color: Colors.white24),
              ),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Icon(Icons.qr_code, color: Color(0xFF6EE7B7), size: 20),
                  const SizedBox(width: 8),
                  const Expanded(
                    child: Text(
                      'Arahkan kamera ke QR Code E-Ticket peserta',
                      style: TextStyle(color: Colors.white, fontSize: 12, fontWeight: FontWeight.bold),
                      textAlign: TextAlign.center,
                    ),
                  ),
                ],
              ),
            ),
          ),

          if (_isProcessing)
            Container(
              color: Colors.black54,
              child: const Center(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    CircularProgressIndicator(color: Color(0xFF6EE7B7)),
                    SizedBox(height: 16),
                    Text('Memverifikasi Tiket...', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
                  ],
                ),
              ),
            ),
        ],
      ),
    );
  }
}
