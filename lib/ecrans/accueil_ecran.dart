import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../providers/auth_provider.dart';
import '../providers/catalogue_provider.dart';
import 'catalogue_ecran.dart';
import 'mes_emprunts_ecran.dart';

class AccueilEcran extends StatefulWidget {
  const AccueilEcran({super.key});

  @override
  State<AccueilEcran> createState() => _AccueilEcranState();
}

class _AccueilEcranState extends State<AccueilEcran> {
  int _ongletActuel = 0; // 0 = Catalogue, 1 = Mes emprunts

  @override
  void initState() {
    super.initState();
    // chargement initial après le premier rendu
    WidgetsBinding.instance.addPostFrameCallback((_) {
      context.read<CatalogueProvider>().chargerLivres();
    });
  }

  @override
  Widget build(BuildContext context) {
    final AuthProvider auth = context.watch<AuthProvider>();

    return Scaffold(
      appBar: AppBar(
        title: Text('Bonjour, ${auth.nomAffiche}'),
        actions: [
          IconButton(
            icon: const Icon(Icons.logout),
            tooltip: 'Se déconnecter',
            onPressed: () => _confirmerDeconnexion(auth),
          ),
        ],
      ),
      // IndexedStack : conserve l'état des deux onglets
      body: IndexedStack(
        index: _ongletActuel,
        children: const [CatalogueEcran(), MesEmpruntsEcran()],
      ),
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _ongletActuel,
        onTap: (int index) {
          setState(() => _ongletActuel = index);
          // recharge pour voir les retours récents
          if (index == 1) {
            context.read<CatalogueProvider>().chargerMesEmprunts();
            context.read<CatalogueProvider>().chargerMesReservations();
          }
        },
        items: const [
          BottomNavigationBarItem(
            icon: Icon(Icons.menu_book),
            label: 'Catalogue',
          ),
          BottomNavigationBarItem(
            icon: Icon(Icons.swap_horiz),
            label: 'Mes emprunts',
          ),
        ],
      ),
    );
  }

  /// confirmation avant de déconnecter
  Future<void> _confirmerDeconnexion(AuthProvider auth) async {
    final bool? confirme = await showDialog<bool>(
      context: context,
      builder: (BuildContext contexte) => AlertDialog(
        title: const Text('Déconnexion'),
        content: const Text('Voulez-vous vraiment vous déconnecter ?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(contexte, false),
            child: const Text('Annuler'),
          ),
          FilledButton(
            onPressed: () => Navigator.pop(contexte, true),
            child: const Text('Se déconnecter'),
          ),
        ],
      ),
    );

    if (confirme == true) await auth.deconnexion();
  }
}
