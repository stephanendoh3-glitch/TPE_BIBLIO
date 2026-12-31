import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../modeles/modeles.dart';
import '../providers/catalogue_provider.dart';
import '../utilitaires/outils.dart';

class MesEmpruntsEcran extends StatelessWidget {
  const MesEmpruntsEcran({super.key});

  @override
  Widget build(BuildContext context) {
    return Consumer<CatalogueProvider>(
      builder: (BuildContext context, CatalogueProvider catalogue, _) {
        if (catalogue.enChargement &&
            catalogue.emprunts.isEmpty &&
            catalogue.reservations.isEmpty) {
          return const Center(child: CircularProgressIndicator());
        }

        if (catalogue.erreur != null && catalogue.emprunts.isEmpty) {
          return Center(
            child: Text(catalogue.erreur!, textAlign: TextAlign.center),
          );
        }

        return RefreshIndicator(
          onRefresh: () async {
            // tire vers le bas pour recharger les deux listes
            await catalogue.chargerMesEmprunts();
            await catalogue.chargerMesReservations();
          },
          child: ListView(
            padding: const EdgeInsets.all(12),
            children: [
              _titreSection(context, 'Mes emprunts'),
              if (catalogue.emprunts.isEmpty)
                const Padding(
                  padding: EdgeInsets.all(16),
                  child: Text(
                    'Vous n\'avez aucun emprunt pour le moment.',
                    style: TextStyle(color: Colors.grey),
                  ),
                )
              else
                ...catalogue.emprunts.map(
                  (Emprunt e) => CarteEmprunt(emprunt: e),
                ),

              const SizedBox(height: 16),

              _titreSection(context, 'Mes réservations'),
              if (catalogue.reservations.isEmpty)
                const Padding(
                  padding: EdgeInsets.all(16),
                  child: Text(
                    'Aucune réservation. Depuis le catalogue, réservez un '
                    'livre indisponible pour le mettre de côté.',
                    style: TextStyle(color: Colors.grey),
                  ),
                )
              else
                ...catalogue.reservations.map(
                  (Reservation r) => CarteReservation(reservation: r),
                ),
            ],
          ),
        );
      },
    );
  }

  /// titre de section avec une barre colorée
  Widget _titreSection(BuildContext context, String texte) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(
        children: [
          Container(
            width: 4,
            height: 18,
            color: Theme.of(context).colorScheme.primary,
          ),
          const SizedBox(width: 8),
          Text(
            texte,
            style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
          ),
        ],
      ),
    );
  }
}

/// carte d'un emprunt avec sa pénalité éventuelle
class CarteEmprunt extends StatelessWidget {
  const CarteEmprunt({super.key, required this.emprunt});

  final Emprunt emprunt;

  @override
  Widget build(BuildContext context) {
    final bool enRetard =
        emprunt.statut == 'en_retard' || emprunt.joursRetard != null;

    return Card(
      // La bordure devient rouge si l'emprunt est en retard.
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: BorderSide(
          color: enRetard ? Colors.red : Colors.transparent,
          width: 1,
        ),
      ),
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Expanded(
                  child: Text(
                    emprunt.titreLivre,
                    style: const TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 15,
                    ),
                  ),
                ),
                BadgeStatut(statut: emprunt.statut),
              ],
            ),
            const SizedBox(height: 8),

            // dates de l'emprunt (RF-26)
            Text('Emprunté le : ${formaterDate(emprunt.dateEmprunt)}'),
            Text(
                'À rendre le : ${formaterDate(emprunt.dateRetourPrevue)}'),
            if (emprunt.dateRetourReelle.isNotEmpty)
              Text('Rendu le : ${formaterDate(emprunt.dateRetourReelle)}'),

            // pénalité si retard (RG-03)
            if (emprunt.joursRetard != null) ...[
              const SizedBox(height: 8),
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: (emprunt.statutPaiement == 'reglee'
                          ? Colors.green
                          : Colors.red)
                      .withOpacity(0.1),
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Row(
                  children: [
                    Icon(
                      emprunt.statutPaiement == 'reglee'
                          ? Icons.check_circle
                          : Icons.warning,
                      color: emprunt.statutPaiement == 'reglee'
                          ? Colors.green
                          : Colors.red,
                      size: 20,
                    ),
                    const SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        'Retard de ${emprunt.joursRetard} jour(s) — '
                        'pénalité : ${formaterMontant(emprunt.montant)} '
                        '(${libelleStatut(emprunt.statutPaiement ?? '')}).',
                        style: const TextStyle(fontSize: 13),
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ],
        ),
      ),
    );
  }
}

/// Carte d'une réservation : livre, date, statut.
class CarteReservation extends StatelessWidget {
  const CarteReservation({super.key, required this.reservation});

  final Reservation reservation;

  @override
  Widget build(BuildContext context) {
    return Card(
      child: ListTile(
        leading: const Icon(Icons.bookmark),
        title: Text(reservation.titreLivre),
        subtitle: Text('Réservé le ${formaterDate(reservation.date)}'),
        trailing: BadgeStatut(statut: reservation.statut),
      ),
    );
  }
}
