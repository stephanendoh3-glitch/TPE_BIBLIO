import 'package:flutter/material.dart';

import '../services/api_service.dart';

class AuthProvider extends ChangeNotifier {
  AuthProvider(this._api);

  final ApiService _api;

  /// profil de l'utilisateur connecté (null si déconnecté)
  Map<String, dynamic>? utilisateur;

  /// true pendant un appel réseau
  bool enChargement = false;

  /// message d'erreur à afficher (null si tout va bien)
  String? erreur;

  /// L'utilisateur est-il connecté ?
  bool get connecte => utilisateur != null;

  /// Nom à afficher dans l'interface.
  String get nomAffiche => utilisateur?['nom'] as String? ?? 'Utilisateur';

  Future<void> connexion(String email, String motDePasse) async {
    enChargement = true;
    erreur = null;
    notifyListeners();

    try {
      final Map<String, dynamic> donnees =
          await _api.connexion(email, motDePasse);
      // Le serveur renvoie { "token": "...", "utilisateur": {...} }.
      _api.jeton = donnees['token'] as String; // mémorisé pour les requêtes
      utilisateur = donnees['utilisateur'] as Map<String, dynamic>;
    } on ApiException catch (e) {
      // erreur métier renvoyée par l'API
      erreur = e.message;
    } catch (_) {
      // erreur réseau (serveur éteint, Wi-Fi…)
      erreur =
          'Impossible de joindre le serveur.\n'
          'Vérifiez que Laravel est démarré (php artisan serve) '
          'et que baseUrl est correcte dans api_service.dart.';
    }

    enChargement = false;
    notifyListeners();
  }

  Future<void> deconnexion() async {
    await _api.deconnexion(); // remet aussi _api.jeton à null
    utilisateur = null;
    notifyListeners(); // l'application réaffiche l'écran de connexion
  }
}
