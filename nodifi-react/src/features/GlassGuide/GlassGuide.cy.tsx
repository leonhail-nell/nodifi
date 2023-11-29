import { GlassGuide } from '@/components';
import { withBaseProviders } from '@/utils';
import { faker } from '@faker-js/faker';

describe('ApplicantSituationForm', () => {
  const WrappedComponent = withBaseProviders(GlassGuide, { baseUrl: 'http://localhost/', token: '' });

  before(() => {
    cy.mockEndpoint([
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/years',
        response: Array.from({ length: 30 }, () =>
          faker.date.between({ from: '2021-01-01', to: '2023-01-01' }).getFullYear()
        ),
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/manufacturers',
        response: Array.from({ length: 30 }, () => ({
          id: faker.string.alpha({ length: 3 }),
          name: faker.string.alpha({ length: 3 }),
        })),
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/models',
        response: {},
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/auto-details',
        response: {},
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/variants',
        response: {},
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/kilometer-adjustment',
        response: {},
      },
      {
        method: 'get',
        endpoint: 'http://localhost/glass-guide/vehicle-specification',
        response: {},
      },
    ]);
  });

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
  });

  it('changing year clears other dropdowns', () => {
    cy.get('#year').click();
    cy.contains('2022').click();
    cy.get('#year').should('have.value', '2022');
    cy.get('#manufacturer').click();

    cy.get('#year').click();
    cy.contains('2021').click();
    cy.get('#year').should('have.value', '2021');
    cy.get('#manufacturer').should('have.value', '');
  });
});
