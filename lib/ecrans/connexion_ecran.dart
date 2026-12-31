import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import '../providers/auth_provider.dart';

class ConnexionEcran extends StatefulWidget {
  const ConnexionEcran({super.key});

  @override
  State<ConnexionEcran> createState() => _ConnexionEcranState();
}

class _ConnexionEcranState extends State<ConnexionEcran> {
  final TextEditingController _email = TextEditingController();
  final TextEditingController _motDePasse = TextEditingController();

  // pour valider tous les champs d'un coup
  final GlobalKey<FormState> _cleFormulaire = GlobalKey<FormState>();

  @override
  Widget build(BuildContext context) {
    return Consumer<AuthProvider>(
      builder: (BuildContext context, AuthProvider auth, _) {
        return Scaffold(
          body: Center(
            // évite l'overflow quand le clavier s'ouvre
            child: SingleChildScrollView(
              padding: const EdgeInsets.all(24),
              child: Form(
                key: _cleFormulaire,
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    const Icon(Icons.local_library, size: 72),
                    const SizedBox(height: 8),
                    Text(
                      'Bibliothèque universitaire',
                      textAlign: TextAlign.center,
                      style: Theme.of(context).textTheme.headlineSmall,
                    ),
                    const SizedBox(height: 4),
                    Text(
                      'V2 — connexion à l\'API Laravel',
                      textAlign: TextAlign.center,
                      style: Theme.of(context).textTheme.bodySmall,
                    ),
                    const SizedBox(height: 32),

                    TextFormField(
                      controller: _email,
                      keyboardType: TextInputType.emailAddress,
                      decoration: const InputDecoration(
                        labelText: 'Email',
                        prefixIcon: Icon(Icons.email),
                        border: OutlineInputBorder(),
                      ),
                      validator: (String? valeur) {
                        if (valeur == null || valeur.isEmpty) {
                          return 'Veuillez saisir votre email.';
                        }
                        if (!valeur.contains('@')) {
                          return 'Cet email ne semble pas valide.';
                        }
                        return null; // champ valide
                      },
                    ),
                    const SizedBox(height: 16),

                    TextFormField(
                      controller: _motDePasse,
                      obscureText: true, // affiche des ●●●● au lieu du texte
                      decoration: const InputDecoration(
                        labelText: 'Mot de passe',
                        prefixIcon: Icon(Icons.lock),
                        border: OutlineInputBorder(),
                      ),
                      validator: (String? valeur) {
                        if (valeur == null || valeur.isEmpty) {
                          return 'Veuillez saisir votre mot de passe.';
                        }
                        return null;
                      },
                    ),
                    const SizedBox(height: 24),

                    if (auth.erreur != null)
                      Padding(
                        padding: const EdgeInsets.only(bottom: 16),
                        child: Text(
                          auth.erreur!,
                          style: const TextStyle(color: Colors.red),
                          textAlign: TextAlign.center,
                        ),
                      ),

                    FilledButton(
                      onPressed:
                          auth.enChargement ? null : () => _seConnecter(auth),
                      style: FilledButton.styleFrom(
                        padding: const EdgeInsets.symmetric(vertical: 14),
                      ),
                      child: auth.enChargement
                          ? const SizedBox(
                              height: 20,
                              width: 20,
                              child: CircularProgressIndicator(strokeWidth: 2),
                            )
                          : const Text('Se connecter'),
                    ),
                  ],
                ),
              ),
            ),
          ),
        );
      },
    );
  }

  Future<void> _seConnecter(AuthProvider auth) async {
    if (!(_cleFormulaire.currentState?.validate() ?? false)) return;

    // les erreurs sont rangées dans auth.erreur et affichées plus haut
    await auth.connexion(
      _email.text.trim(),
      _motDePasse.text,
    );
    // si succès, main.dart change d'écran tout seul
  }

  @override
  void dispose() {
    // évite les fuites de mémoire
    _email.dispose();
    _motDePasse.dispose();
    super.dispose();
  }
}
