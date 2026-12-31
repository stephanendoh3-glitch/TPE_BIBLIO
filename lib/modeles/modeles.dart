/// Un livre du catalogue.
class Livre {
  final int id;
  final String titre;
  final String auteur;
  final String isbn;
  final String categorie;          // libellé de la catégorie (ex. « Roman »)
  final int nombreExemplaires;     // nombre total d'exemplaires possédés
  final int exemplairesDisponibles; // exemplaires présents en ce moment

  Livre({
    required this.id,
    required this.titre,
    required this.auteur,
    required this.isbn,
    required this.categorie,
    required this.nombreExemplaires,
    required this.exemplairesDisponibles,
  });

  factory Livre.fromJson(Map<String, dynamic> j) {
    return Livre(
      id: j['id'] as int,
      titre: j['titre'] as String? ?? '',
      auteur: j['auteur'] as String? ?? '',
      isbn: j['isbn'] as String? ?? '',
      // on ne garde que le libellé de l'objet categorie
      categorie: j['categorie'] is Map ? (j['categorie']['libelle'] as String? ?? '') : '',
      nombreExemplaires: j['nombre_exemplaires'] as int? ?? 0,
      exemplairesDisponibles: j['exemplaires_disponibles'] as int? ?? 0,
    );
  }

  bool get disponible => exemplairesDisponibles > 0;
}

/// Un emprunt, avec sa pénalité éventuelle.
class Emprunt {
  final int id;
  final String titreLivre;
  final String dateEmprunt;       // dates reçues au format ISO (texte)
  final String dateRetourPrevue;
  final String dateRetourReelle;  // vide (« ») si pas encore rendu
  final String statut;            // en_cours / retourne / en_retard
  // Champs de la pénalité : null s'il n'y a pas eu de retard.
  final int? joursRetard;
  final double? montant;
  final String? statutPaiement;   // en_attente / reglee

  Emprunt({
    required this.id,
    required this.titreLivre,
    required this.dateEmprunt,
    required this.dateRetourPrevue,
    required this.dateRetourReelle,
    required this.statut,
    this.joursRetard,
    this.montant,
    this.statutPaiement,
  });

  factory Emprunt.fromJson(Map<String, dynamic> j) {
    final livre = j['livre'] as Map<String, dynamic>?;
    final penalite = j['penalite'] as Map<String, dynamic>?;

    return Emprunt(
      id: j['id'] as int,
      titreLivre: livre?['titre'] as String? ?? '(livre supprimé)',
      dateEmprunt: j['date_emprunt'] as String? ?? '',
      dateRetourPrevue: j['date_retour_prevue'] as String? ?? '',
      dateRetourReelle: j['date_retour_reelle'] as String? ?? '',
      statut: j['statut'] as String? ?? 'en_cours',
      joursRetard: penalite?['jours_retard'] as int?,
      // montant reçu en texte, à convertir en nombre
      montant: penalite == null ? null : double.tryParse('${penalite['montant']}'),
      statutPaiement: penalite?['statut_paiement'] as String?,
    );
  }
}

/// Une réservation de l'utilisateur connecté.
class Reservation {
  final int id;
  final String titreLivre;
  final String date;
  final String statut; // en_attente / disponible / satisfaite / annulee

  Reservation({
    required this.id,
    required this.titreLivre,
    required this.date,
    required this.statut,
  });

  factory Reservation.fromJson(Map<String, dynamic> j) {
    final livre = j['livre'] as Map<String, dynamic>?;
    return Reservation(
      id: j['id'] as int,
      titreLivre: livre?['titre'] as String? ?? '(livre supprimé)',
      date: j['date'] as String? ?? '',
      statut: j['statut'] as String? ?? 'en_attente',
    );
  }
}
