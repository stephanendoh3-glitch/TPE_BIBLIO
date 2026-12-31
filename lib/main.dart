import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import 'ecrans/accueil_ecran.dart';
import 'ecrans/connexion_ecran.dart';
import 'providers/auth_provider.dart';
import 'providers/catalogue_provider.dart';
import 'services/api_service.dart';

void main() {
  // à adapter : 10.0.2.2 = PC hôte vu depuis l'émulateur Android
  final ApiService api = ApiService(baseUrl: 'http://192.168.0.114:8000/api');

  runApp(BibliothequeApp(api: api));
}

class BibliothequeApp extends StatelessWidget {
  const BibliothequeApp({super.key, required this.api});

  final ApiService api;

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider(api)),
        ChangeNotifierProvider(create: (_) => CatalogueProvider(api)),
      ],
      child: Consumer<AuthProvider>(
        builder: (BuildContext context, AuthProvider auth, _) {
          return MaterialApp(
            title: 'Bibliothèque universitaire — V2',
            debugShowCheckedModeBanner: false, // retire le bandeau « debug »
            theme: ThemeData(
              useMaterial3: true,
              colorSchemeSeed: Colors.indigo, // couleur dominante de l'app
            ),
            home: auth.connecte ? const AccueilEcran() : const ConnexionEcran(),
          );
        },
      ),
    );
  }
}
