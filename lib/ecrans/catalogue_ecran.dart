import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../modeles/modeles.dart';
import '../providers/catalogue_provider.dart';
import 'detail_livre_ecran.dart';

class CatalogueEcran extends StatefulWidget {
  const CatalogueEcran({super.key});

  @override
  State<CatalogueEcran> createState() => _CatalogueEcranState();
}

class _CatalogueEcranState extends State<CatalogueEcran> {
  final TextEditingController _recherche = TextEditingController();

  @override
  Widget build(BuildContext context) {
    return Consumer<CatalogueProvider>(
      builder: (BuildContext context, CatalogueProvider catalogue, _) {
        return Column(
          children: [
            Padding(
              padding: const EdgeInsets.fromLTRB(12, 12, 12, 4),
              child: TextField(
                controller: _recherche,
                textInputAction: TextInputAction.search,
                onSubmitted: (String valeur) =>
                    catalogue.chargerLivres(recherche: valeur),
                decoration: InputDecoration(
                  hintText: 'Titre, auteur ou catégorie… (exigence RF-21)',
                  prefixIcon: const Icon(Icons.search),
                  suffixIcon: IconButton(
                    icon: const Icon(Icons.close),
                    tooltip: 'Effacer la recherche',
                    onPressed: () {
                      _recherche.clear();
                      catalogue.chargerLivres(recherche: '');
                    },
                  ),
                  border: const OutlineInputBorder(),
                ),
              ),
            ),

            Expanded(
              child: _zoneResultats(catalogue),
            ),
          ],
        );
      },
    );
  }

  /// affichage selon l'état : chargement, erreur, vide ou liste
  Widget _zoneResultats(CatalogueProvider catalogue) {
    // chargement en cours
    if (catalogue.enChargement && catalogue.livres.isEmpty) {
      return const Center(child: CircularProgressIndicator());
    }

    // erreur réseau ou serveur
    if (catalogue.erreur != null) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.wifi_off, size: 48, color: Colors.grey),
            const SizedBox(height: 8),
            Text(catalogue.erreur!, textAlign: TextAlign.center),
            const SizedBox(height: 12),
            OutlinedButton(
              onPressed: () => catalogue.chargerLivres(recherche: ''),
              child: const Text('Réessayer'),
            ),
          ],
        ),
      );
    }

    // aucun résultat
    if (catalogue.livres.isEmpty) {
      return const Center(child: Text('Aucun livre trouvé.'));
    }

    // la liste des livres
    return RefreshIndicator(
      onRefresh: () =>
          catalogue.chargerLivres(recherche: catalogue.rechercheActuelle),
      child: ListView.builder(
        padding: const EdgeInsets.all(12),
        itemCount: catalogue.livres.length,
        itemBuilder: (BuildContext contexte, int index) {
          final Livre livre = catalogue.livres[index];
          return CarteLivre(livre: livre);
        },
      ),
    );
  }

  @override
  void dispose() {
    _recherche.dispose();
    super.dispose();
  }
}

/// carte d'un livre
class CarteLivre extends StatelessWidget {
  const CarteLivre({super.key, required this.livre});

  final Livre livre;

  @override
  Widget build(BuildContext context) {
    final bool dispo = livre.disponible;

    return Card(
      child: InkWell(
        borderRadius: BorderRadius.circular(12),
        onTap: () {
          // ouvre l'écran de détail
          Navigator.push(
            context,
            MaterialPageRoute<void>(
              builder: (BuildContext contexte) => DetailLivreEcran(livre: livre),
            ),
          );
        },
        child: Padding(
          padding: const EdgeInsets.all(12),
          child: Row(
            children: [
              // Icône du livre, teintée selon la disponibilité.
              Icon(
                Icons.menu_book,
                size: 40,
                color: dispo ? Colors.green : Colors.orange,
              ),
              const SizedBox(width: 12),

              // titre + auteur + catégorie
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      livre.titre,
                      style: const TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 16,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(livre.auteur),
                    Text(
                      livre.categorie.isEmpty
                          ? 'Sans catégorie'
                          : livre.categorie,
                      style: TextStyle(
                        fontSize: 12,
                        color: Colors.grey[600],
                      ),
                    ),
                  ],
                ),
              ),

              // À droite : badge de disponibilité.
              Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text(
                    dispo ? 'Disponible' : 'Indisponible',
                    style: TextStyle(
                      color: dispo ? Colors.green : Colors.orange,
                      fontWeight: FontWeight.bold,
                      fontSize: 12,
                    ),
                  ),
                  Text(
                    '${livre.exemplairesDisponibles}/${livre.nombreExemplaires}',
                    style: TextStyle(fontSize: 12, color: Colors.grey[600]),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}
