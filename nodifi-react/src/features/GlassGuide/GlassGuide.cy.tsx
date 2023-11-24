import { GlassGuide } from '@/components';
import { MockClient, withBaseProviders } from '@/utils';
import { faker } from '@faker-js/faker';

// .mockEndpoint('get', '/glass-guide/years').withResponse(GlassGuideYears)
// .mockEndpoint('get', '/glass-guide/manufacturers').withResponse(GlassGuideManufacturers)
// .mockEndpoint('get', '/glass-guide/models').withResponse(GlassGuideModels)
// .mockEndpoint('get', '/glass-guide/auto-details').withResponse(GlassGuideAutoDetails)
// .mockEndpoint('get', '/glass-guide/variants').withResponse(GlassGuideVariants)
// .mockEndpoint('get', '/glass-guide/kilometer-adjustment').withResponse(KilometerAdjustment)
// .mockEndpoint('get', '/glass-guide/vehicle-specification').withResponse(GlassGuideVehicleSpecification)

describe('ApplicantSituationForm', () => {
  const client = new MockClient()
    .mockEndpoint(
      'get',
      '/glass-guide/years',
      Array.from({ length: 30 }, () => faker.date.between({ from: '1900-01-01', to: '2023-01-01' }).getFullYear())
    )
    .mockEndpoint(
      'get',
      '/glass-guide/manufacturers',
      Array.from({ length: 30 }, () => ({
        id: faker.string.alpha({ length: 3 }),
        name: faker.string.alpha({ length: 3 }),
      }))
    )
    .mockEndpoint('get', '/glass-guide/models', {})
    .mockEndpoint('get', '/glass-guide/auto-details', {})
    .mockEndpoint('get', '/glass-guide/variants', {})
    .mockEndpoint('get', '/glass-guide/kilometer-adjustment', {})
    .mockEndpoint('get', '/glass-guide/vehicle-specification', {});

  const WrappedComponent = withBaseProviders(GlassGuide, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders glass guide component with correct fields', () => {
    cy.contains("Glass's Guide").should('exist');
    cy.contains('Year').should('exist');
    cy.contains('Manufacturer').should('exist');
    cy.contains('Model').should('exist');
    cy.contains('Variant').should('exist');
    cy.contains('Select Vehicle').should('exist');
  });

  it('it can select vehicle', () => {
    cy.get('#year').click();
    cy.contains('2022').click();
    cy.get('#year').should('have.value', '2022');
    cy.get('#manufacturer').click();
    cy.contains('ABARTH').click();
    cy.get('#manufacturer').should('have.value', 'ABARTH');
    cy.get('#model').click();
    cy.contains('595').click();
    cy.get('#model').should('have.value', '595');
    cy.contains('COMPETIZIONE').click();
    cy.contains('NVIC').should('exist');
    cy.contains('09Q422').should('exist');
  });

  it('changing year clears other dropdowns', () => {
    cy.get('#year').click();
    cy.contains('2022').click();
    cy.get('#year').should('have.value', '2022');
    cy.get('#manufacturer').click();
    cy.contains('ABARTH').click();
    cy.get('#manufacturer').should('have.value', 'ABARTH');
    cy.get('#model').click();
    cy.contains('595').click();
    cy.get('#model').should('have.value', '595');
    cy.contains('COMPETIZIONE').click();
    cy.contains('NVIC').should('exist');
    cy.contains('09Q422').should('exist');

    cy.get('#year').click();
    cy.contains('2020').click();
    cy.get('#year').should('have.value', '2020');
    cy.get('#manufacturer').should('have.value', '');
    cy.get('#model').should('have.value', '');
  });
});
