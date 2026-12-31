import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../modeles/modeles.dart';
import '../providers/catalogue_provider.dart';

class DetailLivreEcran extends StatefulWidget {
  const DetailLivreEcran({super.key, required this.livre});

  final Livre livre;

  @override
  State<DetailLivreEcran> createState() => _DetailLivreEcranState();
}

class _DetailLivreEcranState extends State<DetailLivreEcran> {
  bool _enCours = false; // true pendant l'appel réseau de la réservation

  // ligne etiquette : valeur, réutilisée pour chaque info
  Widget _ligne(String etiquette, String valeur) {
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 6),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 110,
            child: Text(
              etiquette,
              style: TextStyle(color: Colors.grey[600], fontSize: 13),
            ),
          ),
          Expanded(
            child: Text(
              valeur,
              style: const TextStyle(fontWeight: FontWeight.w500),
            ),
          ),
        ],
      ),
    );
  }

  Future<void> _reserver() async {
    setState(() => _enCours = true);

    final CatalogueProvider catalogue = context.read<CatalogueProvider>();
    final bool succes = await catalogue.reserver(widget.livre.id);

    setState(() => _enCours = false);

    if (!mounted) return; // l'écran a peut-être été fermé entre-temps
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(
          succes
              ? 'Réservation enregistrée ! Retrouvez-la dans « Mes emprunts ».'
              : (catalogue.derniereErreur ?? 'Réservation impossible.'),
        ),
        backgroundColor: succes ? Colors.green : Colors.red,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final Livre livre = widget.livre;
    final bool dispo = livre.disponible;

    return Scaffold(
      appBar: AppBar(title: const Text('Détail du livre')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Text(
            livre.titre,
            style: Theme.of(context).textTheme.headlineSmall,
          ),
          const SizedBox(height: 4),
          Text(
            livre.categorie.isEmpty
                ? 'Sans catégorie'
                : 'Catégorie : ${livre.categorie}',
            style: TextStyle(color: Colors.grey[600]),
          ),
          const SizedBox(height: 16),

          // informations du livre (RF-25)
          Card(
            child: Padding(
              padding: const EdgeInsets.all(12),
              child: Column(
                children: [
                  _ligne('Auteur', livre.auteur),
                  _ligne('ISBN', livre.isbn.isEmpty ? '—' : livre.isbn),
                  _ligne('Exemplaires',
                      '${livre.exemplairesDisponibles} disponibles / ${livre.nombreExemplaires} au total'),
                  _ligne('Statut', dispo ? 'Empruntable' : 'Tous prêtés'),
                ],
              ),
            ),
          ),
          const SizedBox(height: 24),

          if (dispo)
            // livre disponible : pas de réservation nécessaire
            const Card(
              color: Color(0xFFE8F5E9), // vert très clair
              child: Padding(
                padding: EdgeInsets.all(12),
                child: Text(
                  '✓ Un exemplaire est disponible : passez à la bibliothèque '
                  'avec votre matricule pour l\'emprunter.',
                ),
              ),
            )
          else
            FilledButton.icon(
              onPressed: _enCours ? null : _reserver,
              style: FilledButton.styleFrom(
                padding: const EdgeInsets.symmetric(vertical: 14),
              ),
              icon: _enCours
                  ? const SizedBox(
                      height: 18,
                      width: 18,
                      child: CircularProgressIndicator(strokeWidth: 2),
                    )
                  : const Icon(Icons.notifications_active),
              label: const Text('Réserver cet ouvrage'),
            ),
          const SizedBox(height: 8),
          const Text(
            'Vous serez prévenu dans l\'onglet « Mes emprunts » dès qu\'un '
            'exemplaire est mis de côté pour vous.',
            style: TextStyle(fontSize: 12, color: Colors.grey),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }
}
