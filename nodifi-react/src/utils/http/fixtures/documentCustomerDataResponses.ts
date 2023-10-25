export const PersonCustomer: App.Data.Document.CustomerData = {
  name: 'Jason Argonaut',
  address: {
    streetNumber: '6',
    streetName: 'Halton',
    streetType: 'Place',
    suburb: 'Balcatta',
    state: 'Western Australia',
    postcode: '6021',
    country: 'Australia',
    full: '6 Halton Place, Balcatta, Western Australia, Australia, 6021',
  },
  abn: '',
};

export const BusinessCustomer: App.Data.Document.CustomerData = {
  name: 'Lending Money Company',
  address: {
    streetNumber: '56',
    streetName: 'Hello',
    streetType: 'Place',
    suburb: 'Hindmarsh',
    state: 'South Australia',
    postcode: '5091',
    country: 'Australia',
    full: '56 Hello Place, Hindmarsh, South Australia, 5091',
  },
  abn: '123 456 789 01',
};

export const EmptyCustomer = null;
