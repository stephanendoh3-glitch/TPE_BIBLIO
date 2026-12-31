import 'package:flutter/material.dart';

import '../modeles/modeles.dart';
import '../services/api_service.dart';

class CatalogueProvider extends ChangeNotifier {
  CatalogueProvider(this._api);

  final ApiService _api;

  // état affiché par l'interface
  List<Livre> livres = [];
  List<Emprunt> emprunts = [];
  List<Reservation> reservations = [];
  bool enChargement = false;
  String? erreur;
  String rechercheActuelle = '';

  /// charge les livres ; [recherche] vide = tout le catalogue
  Future<void> chargerLivres({String? recherche}) async {
    enChargement = true;
    erreur = null;
    if (recherche != null) rechercheActuelle = recherche;
    notifyListeners();

    try {
      livres = await _api.chargerLivres(recherche: rechercheActuelle);
    } on ApiException catch (e) {
      erreur = e.message;
    } catch (_) {
      erreur = 'Erreur réseau : vérifiez la connexion et le serveur.';
    }

    enChargement = false;
    notifyListeners();
  }

  Future<void> chargerMesEmprunts() async {
    enChargement = true;
    erreur = null;
    notifyListeners();

    try {
      emprunts = await _api.chargerMesEmprunts();
    } on ApiException catch (e) {
      erreur = e.message;
    } catch (_) {
      erreur = 'Erreur réseau : vérifiez la connexion et le serveur.';
    }

    enChargement = false;
    notifyListeners();
  }

  Future<void> chargerMesReservations() async {
    try {
      reservations = await _api.chargerMesReservations();
      notifyListeners();
    } catch (_) {
      // erreur ignorée : la liste se recharge à chaque ouverture d'onglet
    }
  }

  /// réserve [livreId] ; renvoie true si succès, false sinon
  /// ([derniereErreur] contient alors le message du serveur)
  Future<bool> reserver(int livreId) async {
    try {
      await _api.reserver(livreId);
      // On recharge les réservations pour que l'onglet soit à jour.
      await chargerMesReservations();
      return true;
    } on ApiException catch (e) {
      derniereErreur = e.message;
      return false;
    } catch (_) {
      derniereErreur = 'Erreur réseau pendant la réservation.';
      return false;
    }
  }

  /// Message d'erreur de la dernière action (consulté par l'écran).
  String? derniereErreur;
}
