import { ApplicationErrorBoundary } from '@/components';
import { NavigationProvider } from '@/providers';
import { ApplicationLoader, individualApplicationRoutes } from '@/routes';
import { application, expenses } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Expenses', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: () => [
        {
          path: `v2/applications/:application`,
          errorElement: <ApplicationErrorBoundary />,
          children: [
            {
              element: <NavigationProvider />,
              children: [
                {
                  index: true,
                  element: <ApplicationLoader />,
                },
                ...individualApplicationRoutes(),
              ],
            },
          ],
        },
      ],
      initialRoute: `/v2/applications/${application.get.guid}/individual/expenses`,
    });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/expenses/living`, () => {
        return HttpResponse.json(expenses.initial);
      }),
    ]);
  });

  it('can fill out the expenses form', () => {
    cy.contains('h2', 'Expenses').should('exist');
    cy.contains('Monthly Household Living Expenses').should('exist');

    cy.getByName('foodAndClothing').clear();
    cy.getByName('foodAndClothing').type('100');

    cy.getByName('transport').clear().type('100');
    cy.getByName('utilitiesAndRates').clear().type('100');
    cy.getByName('lifestyle').clear().type('100');
    cy.getByName('tvAndCommunication').clear().type('100');
    cy.getByName('childCareFees').clear().type('100');
    cy.getByName('familyMaintenance').clear().type('100');
    cy.getByName('insurance').clear().type('100');
    cy.getByName('education').clear().type('100');
    cy.getByName('otherLivingExpenses').clear().type('100');
  });
});
