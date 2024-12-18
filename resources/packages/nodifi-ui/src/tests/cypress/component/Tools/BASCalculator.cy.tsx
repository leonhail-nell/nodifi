import { nodifiToolsRoutes } from '@/routes';

describe('BASCalculator', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: nodifiToolsRoutes,
      initialRoute: '/bas-calculator',
    });
  });

  it('it can can calculate GST on Sales and Sales Net of GST', () => {
    cy.contains('h2', 'BAS Profit Calculator').should('exist');
    cy.contains('Total Sales (ex GST)').should('exist');
    cy.contains('Expenses').should('exist');
    cy.contains('Non-Capital / Capital Purchases (ex GST)').should('exist');
    cy.contains('Adjustments (Ex GST)').should('exist');
    cy.contains('Salary & Wages').should('exist');
    cy.contains('Total Expenses (ex GST)').should('exist');
    cy.contains('BAS Profit').should('exist');

    cy.getByName('input.name').clear().type('Jane');
    cy.getByName('input.description').clear().type('Lorem ipsum doler sit amet.');

    cy.getByData('bas-form-add-button').should('exist');
    cy.getByName('input.fiscalQuarters.0.totalSalesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.0.totalPurchasesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.0.adjustments').should('exist');
    cy.getByName('input.fiscalQuarters.0.salariesAndWages').should('exist');

    cy.getByData('bas-form-add-button').click();
    cy.getByName('input.fiscalQuarters.1.totalSalesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.1.totalPurchasesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.1.adjustments').should('exist');
    cy.getByName('input.fiscalQuarters.1.salariesAndWages').should('exist');

    cy.getByData('bas-form-add-button').click();
    cy.getByName('input.fiscalQuarters.2.totalSalesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.2.totalPurchasesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.2.adjustments').should('exist');
    cy.getByName('input.fiscalQuarters.2.salariesAndWages').should('exist');

    cy.getByData('bas-form-add-button').click();
    cy.getByName('input.fiscalQuarters.3.totalSalesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.3.totalPurchasesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.3.adjustments').should('exist');
    cy.getByName('input.fiscalQuarters.3.salariesAndWages').should('exist');

    cy.getByData('bas-form-remove-button').should('exist');
    cy.getByData('bas-form-remove-button').click();
    cy.getByName('input.fiscalQuarters.3.totalSalesExGst').should('not.exist');
    cy.getByName('input.fiscalQuarters.3.totalPurchasesExGst').should('not.exist');
    cy.getByName('input.fiscalQuarters.3.adjustments').should('not.exist');
    cy.getByName('input.fiscalQuarters.3.salariesAndWages').should('not.exist');

    cy.getByData('bas-form-add-button').click();
    cy.getByName('input.fiscalQuarters.3.totalSalesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.3.totalPurchasesExGst').should('exist');
    cy.getByName('input.fiscalQuarters.3.adjustments').should('exist');
    cy.getByName('input.fiscalQuarters.3.salariesAndWages').should('exist');

    cy.getByName('input.fiscalQuarters.0.totalSalesExGst').clear().type('100000', { force: true });
    cy.getByName('input.fiscalQuarters.1.totalSalesExGst').clear().type('100000', { force: true });
    cy.getByName('input.fiscalQuarters.2.totalSalesExGst').clear().type('100000', { force: true });
    cy.getByName('input.fiscalQuarters.3.totalSalesExGst').clear().type('100000', { force: true });
    cy.contains('$400,000.00').should('exist');

    cy.getByName('input.fiscalQuarters.0.totalPurchasesExGst').clear().type('50000', { force: true });
    cy.getByName('input.fiscalQuarters.1.totalPurchasesExGst').clear().type('50000', { force: true });
    cy.getByName('input.fiscalQuarters.2.totalPurchasesExGst').clear().type('50000', { force: true });
    cy.getByName('input.fiscalQuarters.3.totalPurchasesExGst').clear().type('50000', { force: true });
    cy.contains('$200,000.00').should('exist');

    cy.getByName('input.fiscalQuarters.0.adjustments').clear().type('2000', { force: true });
    cy.getByName('input.fiscalQuarters.1.adjustments').clear().type('2000', { force: true });
    cy.getByName('input.fiscalQuarters.2.adjustments').clear().type('2000', { force: true });
    cy.getByName('input.fiscalQuarters.3.adjustments').clear().type('2000', { force: true });

    cy.getByName('input.fiscalQuarters.0.salariesAndWages').clear().type('12000', { force: true });
    cy.getByName('input.fiscalQuarters.1.salariesAndWages').clear().type('12000', { force: true });
    cy.getByName('input.fiscalQuarters.2.salariesAndWages').clear().type('12000', { force: true });
    cy.getByName('input.fiscalQuarters.3.salariesAndWages').clear().type('12000', { force: true });

    cy.contains('$256,000.00').should('exist');
    cy.contains('$144,000.00').should('exist');
  });
});
