import 'https://cdn.jsdelivr.net/gh/orestbida/cookieconsent@3.1.0/dist/cookieconsent.umd.js';

CookieConsent.run({
    categories: {
        necessary: {
            enabled: true,
            readOnly: true
        },
        analytics: {}
    },

    language: {
        default: 'ca',
        translations: {
            ca: {
                consentModal: {
                    title: 'Utilitzem cookies',
                    description: 'Utilitzem cookies per millorar la teva experiència a la nostra web.',
                    acceptAllBtn: 'Acceptar tot',
                    acceptNecessaryBtn: 'Rebutjar tot',
                    showPreferencesBtn: 'Gestionar preferències'
                },
                preferencesModal: {
                    title: 'Preferències de cookies',
                    acceptAllBtn: 'Acceptar tot',
                    acceptNecessaryBtn: 'Rebutjar tot',
                    savePreferencesBtn: 'Guardar preferències',
                    closeIconLabel: 'Tancar',
                    sections: [
                        {
                            title: 'Ús de cookies',
                            description: 'Utilitzem cookies per millorar la teva experiència de navegació.'
                        },
                        {
                            title: 'Cookies estrictament necessàries',
                            description: 'Aquestes cookies són essencials pel funcionament de la web.',
                            linkedCategory: 'necessary'
                        },
                        {
                            title: 'Cookies d\'anàlisi',
                            description: 'Aquestes cookies ens ajuden a entendre com els usuaris interactuen amb la web.',
                            linkedCategory: 'analytics'
                        }
                    ]
                }
            }
        }
    }
});
