import { GlassGuide } from '@/components';
import { BaseProvider } from '@/providers';
import { faker } from '@faker-js/faker';
import { HttpResponse, http } from 'msw';

describe('ApplicantSituationForm', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <GlassGuide />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/glass-guide/years', () => {
        return HttpResponse.json(
          Array.from({ length: 30 }, () => faker.date.between({ from: '2021-01-01', to: '2023-01-01' }).getFullYear())
        );
      }),
      http.get('http://localhost/glass-guide/manufacturers', () => {
        return HttpResponse.json(
          Array.from({ length: 30 }, () => ({
            id: faker.string.alpha({ length: 3 }),
            name: faker.string.alpha({ length: 3 }),
          }))
        );
      }),
      http.get('http://localhost/glass-guide/models', () => {
        return HttpResponse.json({});
      }),
      http.get('http://localhost/glass-guide/auto-details', () => {
        return HttpResponse.json({});
      }),
      http.get('http://localhost/glass-guide/variants', () => {
        return HttpResponse.json({});
      }),
      http.get('http://localhost/glass-guide/kilometer-adjustment', () => {
        return HttpResponse.json({});
      }),
      http.get('http://localhost/glass-guide/vehicle-specification', () => {
        return HttpResponse.json({});
      }),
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
