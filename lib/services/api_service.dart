import 'dart:convert'; // jsonEncode / jsonDecode

import 'package:http/http.dart' as http;

import '../modeles/modeles.dart';

/// Exception avec un message lisible à afficher.
class ApiException implements Exception {
  final String message;
  ApiException(this.message);
  @override
  String toString() => message; // pour que print(e) soit lisible
}

class ApiService {
  ApiService({required this.baseUrl});

  /// 10.0.2.2 = PC hôte vu depuis l'émulateur Android
  final String baseUrl;

  /// jeton reçu à la connexion (null si déconnecté)
  String? jeton;

  /// en-têtes communs à toutes les requêtes
  Map<String, String> _entetes() => {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        if (jeton != null) 'Authorization': 'Bearer $jeton',
      };

  /// décode la réponse ou lève une ApiException
  dynamic _decoder(http.Response reponse) {
    // décodage utf8 pour les accents
    final dynamic corps = jsonDecode(utf8.decode(reponse.bodyBytes));

    final bool ok = reponse.statusCode >= 200 && reponse.statusCode < 300;
    if (ok) return corps;

    // message lisible si le serveur en fournit un
    String message = 'Erreur ${reponse.statusCode}';
    if (corps is Map) {
      if (corps['errors'] is Map) {
        // erreurs de validation Laravel (code 422)
        final errs = (corps['errors'] as Map).values.first;
        message = (errs as List).first.toString();
      } else if (corps['message'] is String) {
        message = corps['message'] as String;
      }
    }
    throw ApiException(message);
  }

  Future<Map<String, dynamic>> connexion(String email, String motDePasse) async {
    final reponse = await http.post(
      Uri.parse('$baseUrl/connexion'),
      headers: _entetes(),
      body: jsonEncode({'email': email, 'password': motDePasse}),
    );
    return _decoder(reponse) as Map<String, dynamic>;
  }

  Future<void> deconnexion() async {
    try {
      await http.post(Uri.parse('$baseUrl/deconnexion'), headers: _entetes());
    } catch (_) {
      // erreur ignorée : la déconnexion locale se fait quand même
    }
    jeton = null;
  }

  Future<List<Livre>> chargerLivres({String recherche = ''}) async {
    final String suffixe =
        recherche.isEmpty ? '' : '?recherche=${Uri.encodeComponent(recherche)}';
    final reponse = await http.get(
      Uri.parse('$baseUrl/livres$suffixe'),
      headers: _entetes(),
    );
    // JSON -> objets Livre
    final liste = _decoder(reponse) as List;
    return liste
        .map((element) => Livre.fromJson(element as Map<String, dynamic>))
        .toList();
  }

  Future<Livre> chargerLivre(int id) async {
    final reponse =
        await http.get(Uri.parse('$baseUrl/livres/$id'), headers: _entetes());
    return Livre.fromJson(_decoder(reponse) as Map<String, dynamic>);
  }

  Future<List<Emprunt>> chargerMesEmprunts() async {
    final reponse = await http.get(
      Uri.parse('$baseUrl/mes-emprunts'),
      headers: _entetes(),
    );
    final liste = _decoder(reponse) as List;
    return liste
        .map((element) => Emprunt.fromJson(element as Map<String, dynamic>))
        .toList();
  }

  Future<List<Reservation>> chargerMesReservations() async {
    final reponse = await http.get(
      Uri.parse('$baseUrl/mes-reservations'),
      headers: _entetes(),
    );
    final liste = _decoder(reponse) as List;
    return liste
        .map((element) => Reservation.fromJson(element as Map<String, dynamic>))
        .toList();
  }

  Future<void> reserver(int livreId) async {
    final reponse = await http.post(
      Uri.parse('$baseUrl/livres/$livreId/reservations'),
      headers: _entetes(),
    );
    // corps ignoré : _decoder lève déjà une exception si erreur
    _decoder(reponse);
  }
}
