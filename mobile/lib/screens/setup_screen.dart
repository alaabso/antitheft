import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:permission_handler/permission_handler.dart';
import '../services/native_bridge.dart';

class SetupScreen extends StatefulWidget {
  const SetupScreen({Key? key}) : super(key: key);

  @override
  _SetupScreenState createState() => _SetupScreenState();
}

class _SetupScreenState extends State<SetupScreen> {
  final TextEditingController _numberController = TextEditingController();
  bool _isAdminActive = false;

  @override
  void initState() {
    super.initState();
    _checkAdminStatus();
  }

  Future<void> _checkAdminStatus() async {
    bool active = await NativeBridge.isDeviceAdminActive();
    setState(() {
      _isAdminActive = active;
    });
  }

  Future<void> _requestPermissions() async {
    await [
      Permission.sms,
      Permission.locationAlways,
      Permission.camera,
      Permission.systemAlertWindow,
    ].request();

    if (!_isAdminActive) {
      await NativeBridge.requestDeviceAdmin();
      _checkAdminStatus();
    }
  }

  Future<void> _saveConfig() async {
    final prefs = await SharedPreferences.getInstance();
    if (_numberController.text.isNotEmpty) {
      await prefs.setString('trusted_number', _numberController.text);
      await NativeBridge.setTrustedNumber(_numberController.text);
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
            content: Text('Configuration Saved Successfully & Armed!')),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Anti-Theft Setup')),
      body: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            TextField(
              controller: _numberController,
              decoration: const InputDecoration(
                labelText: 'Trusted Phone Number (for SMS Alerts)',
                border: OutlineInputBorder(),
              ),
              keyboardType: TextInputType.phone,
            ),
            const SizedBox(height: 20),
            ElevatedButton.icon(
              onPressed: _requestPermissions,
              icon: Icon(_isAdminActive ? Icons.check_circle : Icons.warning),
              label: Text(_isAdminActive
                  ? 'Permissions Granted'
                  : 'Grant Required Permissions'),
              style: ElevatedButton.styleFrom(
                backgroundColor: _isAdminActive ? Colors.green : Colors.orange,
              ),
            ),
            const Spacer(),
            SizedBox(
              width: double.infinity,
              height: 55,
              child: ElevatedButton(
                onPressed: _saveConfig,
                style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
                child: const Text('ARM SYSTEM', style: TextStyle(fontSize: 18)),
              ),
            )
          ],
        ),
      ),
    );
  }
}
