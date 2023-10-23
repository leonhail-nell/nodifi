import { AssetInformationForm } from '@/features';
import { MockClient, withBaseProviders } from '@/utils';

describe('AssetInformationForm', () => {
  const client = new MockClient().mockEndpoint('get', 'ping').withResponse({ ping: 'pong' });
  const WrappedComponent = withBaseProviders(AssetInformationForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Asset Type').should('exist');
    cy.contains('Vendor Type').should('exist');
    cy.contains('Vendor Type').should('exist');
    cy.contains('Asset Condition').should('exist');
    cy.contains('New').should('exist');
    cy.contains('Used').should('exist');
    cy.contains('Year of Manufacture').should('exist');
  });

  describe('asset type field', () => {
    it('shows correct options', () => {
      cy.contains('Asset Type').click().focused().click();
      cy.contains('Motor Vehicle').should('exist');
      cy.contains('Leisure Goods').should('exist');
      cy.contains('Heavy Vehicles').should('exist');
      cy.contains('Agricultural Machinery').should('exist');
      cy.contains('Yellow Goods').should('exist');
      cy.contains('Other Equipment').should('exist');
    });

    it('shows subtype field for "Leisure Goods" asset type', () => {
      cy.contains('Asset Type').click().focused().click();
      cy.contains('Leisure Goods').should('exist').click();
      cy.contains('Asset Subtype').should('exist');
    });

    it('show subtype field for "Heavy Vehicles" asset type', () => {
      cy.contains('Asset Type').click().focused().click();
      cy.contains('Heavy Vehicles').should('exist').click();
      cy.contains('Asset Subtype').should('exist');
    });

    it('show subtype field for "Other Equipment" asset type', () => {
      cy.contains('Asset Type').click().focused().click();
      cy.contains('Heavy Vehicles').should('exist').click();
      cy.contains('Asset Subtype').should('exist');
    });
  });

  describe('vendor type field', () => {
    it('shows correct options', () => {
      cy.contains('Dealer').should('exist');
      cy.contains('Private Sale').should('exist');
      cy.contains('Refinance').should('exist');
    });
  });

  describe('asset condition', () => {
    it('shows correct options', () => {
      cy.contains('New').should('exist');
      cy.contains('Used').should('exist');
    });
  });

  describe('year of manufacture', () => {
    it('does not accept non numeric values', () => {
      cy.contains('Year of Manufacture').click();
      cy.focused().type('abc!@#').should('have.value', '');
    });

    it('accepts numeric values in format YYYY', () => {
      cy.contains('Year of Manufacture').click();
      cy.focused().type('12345').should('have.value', '1234');
    });

    it('displays required error', () => {
      cy.contains('Year of Manufacture').click();
      cy.focused().type('1').clear().should('have.value', '');
      cy.contains('Year of manufacture is required');
    });
  });
});
