import 'package:flutter/material.dart';

/// convertit une date ISO en 05/01/2026
String formaterDate(String? iso) {
  if (iso == null || iso.isEmpty) return '—';
  final DateTime? d = DateTime.tryParse(iso);
  if (d == null) return iso; // on affiche le texte brut en secours
  final String jour = d.day.toString().padLeft(2, '0');   // 5 → « 05 »
  final String mois = d.month.toString().padLeft(2, '0');
  return '$jour/$mois/${d.year}';
}

/// montant avec 2 décimales
String formaterMontant(double? montant) {
  if (montant == null) return '—';
  return montant.toStringAsFixed(2);
}

/// statut technique -> texte français
String libelleStatut(String statut) {
  switch (statut) {
    case 'en_cours':
      return 'En cours';
    case 'retourne':
      return 'Retourné';
    case 'en_retard':
      return 'En retard';
    case 'en_attente':
      return 'En attente';
    case 'disponible':
      return 'Disponible !';
    case 'satisfaite':
      return 'Satisfaite';
    case 'annulee':
      return 'Annulée';
    case 'en_attente_paiement':
      return 'En attente de paiement';
    case 'reglee':
      return 'Réglée';
    default:
      return statut; // statut inconnu : on l'affiche tel quel
  }
}

/// couleur associée à chaque statut
Color couleurStatut(String statut) {
  switch (statut) {
    case 'en_cours':
      return Colors.blue;
    case 'retourne':
    case 'satisfaite':
    case 'disponible':
    case 'reglee':
      return Colors.green;
    case 'en_retard':
      return Colors.red;
    case 'en_attente':
    case 'en_attente_paiement':
      return Colors.orange;
    case 'annulee':
      return Colors.grey;
    default:
      return Colors.grey;
  }
}

/// badge coloré du statut, partagé par les écrans
class BadgeStatut extends StatelessWidget {
  final String statut;
  const BadgeStatut({super.key, required this.statut});

  @override
  Widget build(BuildContext context) {
    final Color couleur = couleurStatut(statut);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: couleur.withOpacity(0.15),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Text(
        libelleStatut(statut),
        style: TextStyle(color: couleur, fontWeight: FontWeight.bold, fontSize: 12),
      ),
    );
  }
}
