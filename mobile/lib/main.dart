import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'screens/setup_screen.dart';
import 'screens/stolen_screen.dart';
import 'services/native_bridge.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  
  // Initialize native bridge to listen for background stolen events
  NativeBridge.initialize();

  // Check if device is marked as stolen on startup
  final prefs = await SharedPreferences.getInstance();
  final bool isStolen = prefs.getBool('is_stolen') ?? false;

  runApp(AntiTheftApp(isStolen: isStolen));
}

class AntiTheftApp extends StatelessWidget {
  final bool isStolen;

  const AntiTheftApp({Key? key, required this.isStolen}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Hargeisa Anti-Theft',
      theme: ThemeData(
        primarySwatch: Colors.blue,
        scaffoldBackgroundColor: Colors.white,
      ),
      // If the device is marked stolen, immediately lock them into the stolen screen
      home: isStolen ? const StolenScreen() : const SetupScreen(),
    );
  }
}
