import 'momentum-trail';

declare module 'momentum-trail' {
  export interface RouterGlobal {
    url: 'https://dat.test';
    port: null;
    defaults: [];
    routes: {
      login: { uri: 'login'; methods: ['GET', 'HEAD'] };
      logout: { uri: 'logout'; methods: ['POST'] };
      'password.request': { uri: 'forgot-password'; methods: ['GET', 'HEAD'] };
      'password.reset': { uri: 'reset-password/{token}'; methods: ['GET', 'HEAD'] };
      'password.email': { uri: 'forgot-password'; methods: ['POST'] };
      'password.update': { uri: 'reset-password'; methods: ['POST'] };
      'password.confirmation': { uri: 'user/confirmed-password-status'; methods: ['GET', 'HEAD'] };
      'password.confirm': { uri: 'user/confirm-password'; methods: ['POST'] };
      'inertia.home': { uri: 'home'; methods: ['GET', 'HEAD'] };
      'inertia.index': { uri: '/'; methods: ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'] };
      'inertia.contacts': { uri: 'contacts'; methods: ['GET', 'HEAD'] };
      'inertia.glass-guide': { uri: 'glass-guide'; methods: ['GET', 'HEAD'] };
      'api.v2.csrf-cookie': { uri: 'api/v2/csrf-cookie'; methods: ['GET', 'HEAD'] };
    };
    wildcards: { 'password.*': []; 'inertia.*': []; 'api.*': []; 'api.v2.*': [] };
  }
}
