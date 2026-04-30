import 'package:flutter/material.dart';

class StolenScreen extends StatelessWidget {
  const StolenScreen({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return WillPopScope(
      onWillPop: () async => false, // Prevent back button
      child: Scaffold(
        backgroundColor: Colors.red[900],
        body: const Center(
          child: Padding(
            padding: EdgeInsets.all(24.0),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(Icons.warning_amber_rounded, size: 100, color: Colors.white),
                SizedBox(height: 30),
                Text(
                  "Waa la xidhay teleefanka.\n\nPoliceka waa loo gudbiyey wajiyadiina iyo codkiina.\n\nTeleefankan u celi milkiilaha oo abaal marin 5 dollar ah qaado.",
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    color: Colors.white,
                    fontSize: 24,
                    fontWeight: FontWeight.bold,
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
