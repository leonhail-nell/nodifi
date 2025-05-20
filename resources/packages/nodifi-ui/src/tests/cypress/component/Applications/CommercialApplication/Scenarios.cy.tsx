import { application } from '@cy/fixtures';
import { commercialScenario, entity, facility } from '@cy/fixtures/commercialScenarios';
import {
  EnumsApplicationsApplicationFormType,
  EnumsCommercialLendingProduct,
  EnumsCommercialLendingRepaymentType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { HttpResponse, http } from 'msw';

describe('Scenarios', () => {
  beforeEach(() => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
    ]);
  });

  it('creates a scenario', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios`);

    cy.contains('Proposed Financial Structure').should('exist');
    cy.contains('$3,000,000.00').should('exist');
    cy.contains('Cash flow projection has been provided by the client').should('exist');
    cy.clickButton('Scenario');
    cy.contains('Edit Scenario').should('exist');
    cy.clickButton('Scenarios');
  });

  it('edits a scenario', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios`);

    cy.contains('h2', 'Scenarios').should('exist');
    cy.clickByData('MoreVertIcon');
    cy.contains('Edit').click();
    cy.contains('Edit Scenario').should('exist');
    cy.clickButton('Scenarios');
  });

  it('deletes a scenario', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios`);

    cy.contains('h2', 'Scenarios').should('exist');
    cy.clickByData('MoreVertIcon');
    cy.contains('Delete').click();
    cy.contains('Are you sure you want to delete Proposed Financial Structure from the application?').should('exist');
    cy.getByData('primary-action').click();
  });

  it('duplicates a scenario', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios`);

    cy.clickByData('MoreVertIcon');
    cy.contains('Duplicate').click();
  });

  it('populates the edit scenario form', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.getByName('name').should('have.value', 'Proposed Financial Structure');
    cy.getByName('description')
      .contains(
        'Cash flow projection has been provided by the client showing performance to June 2024 and respective financial performance and measures.'
      )
      .should('exist');
    cy.getByName('securityComments')
      .contains('Smith Scaffolding has a number of securities attached to existing loans.')
      .should('exist');
    cy.getByName('proposedCreditConditions').contains('No conditions mentioned').should('exist');
    cy.getByName('proposedPricing')
      .contains('A broker fee may be attached to the approval of the proposed loan.')
      .should('exist');
    cy.getByName('recommendations')
      .contains(
        'This proposed scenario should be actioned three or less months from the date of this document in order for it to remain relevant'
      )
      .should('exist');
  });

  it('fills in the edit scenario form', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.getByName('name').clear().type('This is the scenario name');
    cy.getByName('description').clear().type('This is the scenario description');
    cy.textBoxField('securityComments').scrollIntoView().click().clear().type('This is the security comments.');
    cy.textBoxField('proposedCreditConditions')
      .scrollIntoView()
      .click()
      .clear()
      .type('This is the proposed credit conditions');
    cy.textBoxField('proposedPricing').scrollIntoView().click().clear().type('This is the proposed pricing.');
    cy.textBoxField('recommendations').scrollIntoView().click().clear().type('This is the recommendations.');
  });

  it('populates the borrowing entities table', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.get('#borrowing-entities tbody > tr:first-child').within(() => {
      cy.getByData('business-name').should('have.text', 'Smith Scaffolding');
      cy.getByData('existing-lending').should('have.text', '$500,000.00');
      cy.getByData('existing-monthly').should('have.text', '$0.00');
      cy.getByData('proposed-lending').should('have.text', '$3,000,000.00');
      cy.getByData('proposed-monthly').should('have.text', '$58,871.25');
      cy.getByData('facility-count').should('have.text', '2');
    });
    cy.get('#borrowing-entities tbody > tr:last-child').within(() => {
      cy.getByData('business-name').should('have.text', 'Total');
      cy.getByData('existing-lending').should('have.text', '$500,000.00');
      cy.getByData('existing-monthly').should('have.text', '$0.00');
      cy.getByData('proposed-lending').should('have.text', '$3,000,000.00');
      cy.getByData('proposed-monthly').should('have.text', '$58,871.25');
      cy.getByData('facility-count').should('have.text', '2');
    });
  });

  it('creates a borrowing entity', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.clickButton('Borrowing Entity');
    cy.contains('Add Borrowing Entity').should('exist');
    cy.contains('Smith Scaffolding HR').should('exist');
    cy.contains('Smith Backup Scaffolding').should('exist');
    cy.contains('Smith & Smith Scaffolding').should('exist');
    cy.clickButton('Back');
  });

  it('populates the use of funds table', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.get('#use-of-funds tbody > tr').should('have.lengthOf', 3);
    cy.get('#use-of-funds tbody > tr:first-child').within(() => {
      cy.getByData('business-name').should('have.text', 'Smith Scaffolding');
      cy.getByData('facility').should('have.text', 'Other');
      cy.getByData('lender').should('have.text', 'ANZ');
      cy.getByData('additional-funds').should('have.text', '$1,000,000.00');
      cy.getByData('amount-financed').should('have.text', '$1,000,000.00');
      cy.getByData('use-of-funds').should('have.text', 'Purchase of commercial equipment.');
    });
    cy.get('#use-of-funds tbody > tr:nth-child(2)').within(() => {
      cy.getByData('business-name').should('have.text', 'Smith Scaffolding');
      cy.getByData('facility').should('have.text', 'Other');
      cy.getByData('lender').should('have.text', 'ANZ');
      cy.getByData('additional-funds').should('have.text', '$1,500,000.00');
      cy.getByData('amount-financed').should('have.text', '$1,000,000.00');
      cy.getByData('use-of-funds').should('have.text', 'Purchase of commercial equipment.');
    });
    cy.get('#use-of-funds tbody > tr:last-child').within(() => {
      cy.getByData('total').should('have.text', '$2,500,000.00');
    });
  });

  it('populates the securities table', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.get('#commercial-scenario-securities tbody > tr').should('have.lengthOf', 5);
    cy.get('#commercial-scenario-securities tbody > tr:nth-child(1)').within(() => {
      cy.getByData('description').should('have.text', 'Commercial Crane');
      cy.getByData('owner').should('have.text', 'Smith Scaffolding');
      cy.getByData('comments').should('have.text', 'Lease of crane for everyday scaffolding activities.');
    });
    cy.get('#commercial-scenario-securities tbody > tr:nth-child(2)').within(() => {
      cy.getByData('description').should('have.text', 'Scaffolding');
      cy.getByData('owner').should('have.text', 'Gary Smith');
      cy.getByData('comments').should('have.text', 'Scaffolding used to build structures.');
    });
    cy.get('#commercial-scenario-securities tbody > tr:nth-child(3)').within(() => {
      cy.getByData('description').should('have.text', 'Commercial Tools');
      cy.getByData('owner').should('have.text', 'Barry Smith');
      cy.getByData('comments').should('have.text', 'Tools of trade.');
    });
    cy.get('#commercial-scenario-securities tbody > tr:nth-child(4)').within(() => {
      cy.getByData('description').should('have.text', 'Work Vehicles');
      cy.getByData('owner').should('have.text', 'Smith Scaffolding');
      cy.getByData('comments').should('have.text', 'Company fleet, mostly compromising of utility vehicles.');
    });
    cy.get('#commercial-scenario-securities tbody > tr:nth-child(5)').within(() => {
      cy.getByData('description').should('have.text', 'UnusedUndisclosed');
      cy.getByData('owner').should('have.text', 'Smith Scaffolding');
      cy.getByData('comments').should('have.text', 'Client has indicated the existing of other funds.');
    });
  });

  it('creates a security', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.clickButton('Create Security');
    cy.getByData('save-security-drawer').within(() => {
      cy.getByName('description').clear().type('This is the security description.');
      cy.getByName('comments').clear().type('This is the security comments.');
    });
    cy.autocomplete('owners', [
      'Smith Scaffolding',
      'Smith Scaffolding HR',
      'Smith Backup Scaffolding',
      'Smith & Smith Scaffolding',
      'Gary Smith',
      'Jenny Smith',
      'Barry Smith',
      'George Smith',
    ]);
    cy.clickByName('owners');
    cy.contains('li', 'Smith Scaffolding').click();
    cy.getByData('save-security-drawer').within(() => {
      cy.clickButton('Save');
    });
  });

  it('cancels a security', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.clickButton('Create Security');
    cy.getByData('save-security-drawer').within(() => {
      cy.clickButton('Cancel');
    });
  });

  it('deletes a security', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.contains('Commercial Crane').click();
    cy.getByData('save-security-drawer').within(() => {
      cy.getByName('description').should('have.value', 'Commercial Crane');
      cy.getByName('comments').should('have.value', 'Lease of crane for everyday scaffolding activities.');
      cy.getByData('owners-autocomplete').should('contain.text', 'Smith Scaffolding');
      cy.clickButton('Delete');
    });
    cy.clickByData('primary-action');
  });

  it('can view formulas', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.contains('View Formulas').click();
    cy.getByData('formulas-drawer').within(() => {
      cy.get('input').type('Cash Paid to');
      cy.contains('Cash Paid to Suppliers').should('exist');
      cy.contains(
        '( Cost of Goods Sold + Previous Year Accounts Payable - Accounts Payable ) + ( Inventory - Previous Year Inventory )'
      ).should('exist');
      cy.clickButton('Close');
    });
  });

  it('populates debt servicing table', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.getByData('servicing-ratios-table')
      .first()
      .within(() => {
        cy.contains('2023').should('exist');

        cy.get('tr:nth-child(1)').contains('Debt to EBITDA');
        cy.get('tr:nth-child(1)').contains('0.25');

        cy.get('tr:nth-child(2)').contains('Debt Service Cover ("DSC")');
        cy.get('tr:nth-child(2)').contains('0');

        cy.get('tr:nth-child(3)').contains('Interest Cover ("ICR")');
        cy.get('tr:nth-child(3)').contains('8.50');
      });
    cy.getByData('servicing-ratios-table')
      .last()
      .within(() => {
        cy.contains('2023').should('exist');

        cy.get('tr:nth-child(1)').contains('Debt to EBITDA');
        cy.get('tr:nth-child(1)').contains('1.50');

        cy.get('tr:nth-child(2)').contains('Debt Service Cover ("DSC")');
        cy.get('tr:nth-child(2)').contains('3.75');

        cy.get('tr:nth-child(3)').contains('Interest Cover ("ICR")');
        cy.get('tr:nth-child(3)').contains('13.08');
      });
    cy.getByData('servicing-exercise-table')
      .first()
      .within(() => {
        cy.contains('2023').should('exist');

        cy.get('tr:nth-child(1)').contains('Net Profit Before Tax').should('exist');
        cy.get('tr:nth-child(1)').contains('$1,100,000.00').should('exist');

        cy.get('tr:nth-child(2)').contains('Depreciation').should('exist');
        cy.get('tr:nth-child(2)').contains('$300,000.00').should('exist');

        cy.get('tr:nth-child(3)').contains('Amortisation').should('exist');
        cy.get('tr:nth-child(3)').contains('$666,000.00').should('exist');

        cy.get('tr:nth-child(4)').contains('Interest').should('exist');
        cy.get('tr:nth-child(4)').contains('$200,000.00').should('exist');

        cy.get('tr:nth-child(5)').contains("Owner's Salary Adjustment").should('exist');
        cy.get('tr:nth-child(5)').contains('$400,000.00').should('exist');

        cy.get('tbody:nth-child(4) > tr').contains('Total Available for Servicing').should('exist');
        cy.get('tbody:nth-child(4) > tr').contains('$2,000,000.00').should('exist');
      });
    cy.getByData('servicing-exercise-table')
      .last()
      .within(() => {
        cy.contains('2023').should('exist');

        cy.get('tr:nth-child(1)').contains('Other').should('exist');
        cy.get('tr:nth-child(1)').contains('$52,828.18').should('exist');

        cy.get('tr:nth-child(2)').contains('Other').should('exist');
        cy.get('tr:nth-child(2)').contains('$480,000.00').should('exist');

        cy.get('tbody:nth-child(4) > tr').contains('Total Commitments').should('exist');
        cy.get('tbody:nth-child(4) > tr').contains('$532,828.18').should('exist');

        cy.get('tfoot > tr:nth-child(1)').contains('Surplus / (Deficit)').should('exist');
        cy.get('tfoot > tr:nth-child(1)').contains('$1,467,171.82').should('exist');
      });
  });

  it('changes the debt servicing source', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.contains('Consolidated Group').click();
    cy.contains('Select Businesses').click();

    cy.getByName('debtServicingBusinesses').should('exist');
    cy.autocomplete('debtServicingBusinesses', [
      'Smith Scaffolding',
      'Smith Scaffolding HR',
      'Smith Backup Scaffolding',
      'Smith & Smith Scaffolding',
    ]);
  });

  it('deletes a scenario from the scenario page', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.clickButton('Delete');
    cy.getByData('primary-action').click();
    cy.contains('h2', 'Scenarios').should('exist');
  });

  it('updates a scenario from the scenario page', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);

    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);
    cy.contains('Edit Scenario').should('exist');
    cy.containsExact('Save').click();
    cy.contains('h2', 'Scenarios').should('exist');
  });

  it('cancels editing of a scenario', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}`);
    cy.contains('Edit Scenario').should('exist');
    cy.clickButton('Cancel');
    cy.contains('h2', 'Scenarios').should('exist');
  });

  it('populates the scenario entity page', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}`
    );

    cy.contains('Business Lending Facilities').should('exist');
    cy.contains('Smith Scaffolding').should('exist');

    // Existing lending table is populated.
    cy.get('#existing-borrowing-entities').within(() => {
      cy.get('tbody > tr').should('have.lengthOf', 2);

      cy.get('tbody > tr:nth-child(1)').contains('F2').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('Other').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('$500,000.00').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('No').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('0%').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('60 Months').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('Principal And Interest').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('$0.00').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('$0.00').should('exist');

      cy.get('tbody > tr:nth-child(2)').contains('Total').should('exist');
      cy.get('tbody > tr:nth-child(2)').contains('$500,000.00').should('exist');
    });

    // Proposed lending table is populated.
    cy.get('#proposed-borrowing-entities').within(() => {
      cy.get('tbody > tr').should('have.lengthOf', 5);

      cy.getByData('show-securities').each((o) => o.click());
      cy.letItCook();

      cy.get('tbody > tr:nth-child(1)').contains('F1').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('Other').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('ANZ').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('$1,000,000.00').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('5%').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('60 Months').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('Principal And Interest').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('$18,871.25').should('exist');
      cy.get('tbody > tr:nth-child(1)').contains('$19,801.18').should('exist');

      cy.get('tbody > tr:nth-child(2)').contains('Scaffolding').should('exist');
      cy.get('tbody > tr:nth-child(2)').contains('Work Vehicles').should('exist');

      cy.get('tbody > tr:nth-child(3)').contains('F2').should('exist');
      cy.get('tbody > tr:nth-child(3)').contains('Other').should('exist');
      cy.get('tbody > tr:nth-child(3)').contains('ING').should('exist');
      cy.get('tbody > tr:nth-child(3)').contains('$2,000,000.00').should('exist');
      cy.get('tbody > tr:nth-child(3)').contains('4%').should('exist');
      cy.get('tbody > tr:nth-child(3)').contains('60 Months').should('exist');
      cy.get('tbody > tr:nth-child(3)').contains('Principal And Interest').should('exist');
      cy.get('tbody > tr:nth-child(3)').contains('$40,000.00').should('exist');
      cy.get('tbody > tr:nth-child(3)').contains('$5,000.00').should('exist');

      cy.get('tbody > tr:nth-child(4)').contains('Commercial Crane').should('exist');
      cy.get('tbody > tr:nth-child(4)').contains('Commercial Tools').should('exist');

      cy.get('tbody > tr:nth-child(5)').contains('Total').should('exist');
      cy.get('tbody > tr:nth-child(5)').contains('$58,871.25').should('exist');
      cy.get('tbody > tr:nth-child(5)').contains('$24,801.18').should('exist');
    });
  });

  it('cancels editing the scenario entity', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}`
    );

    cy.clickButton('Facility');
    cy.contains('h2', 'Add Facility').should('exist');
    cy.contains('h3', 'Smith Scaffolding').should('exist');
    cy.clickButton('Back');
  });

  it('deletes the the scenario entity', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}`
    );

    cy.clickButton('Delete');
    cy.contains('Are you sure you want to delete the business lending facilities from this scenario?').should('exist');
    cy.getByData('primary-action').click();
    cy.contains('h2', 'Edit Scenario').should('exist');
  });

  it('populates the facility form', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.letItCook();

    cy.getByName('existing.amountFinanced').should('have.value', '500,000');
    cy.getByName('existing.product').should('have.value', 'Other');
    cy.getByName('existing.lender').should('have.value', 'ANZ');
    cy.getByName('existing.term').should('have.value', '60');
    cy.getByName('existing.repaymentType').should('have.value', 'Principal And Interest');
    cy.getByName('existing.interestRate').should('have.value', '2.5');
    cy.getByName('existing.interestRateBuffer').should('have.value', '4.25');
    cy.getByName('existing.loanReference').should('have.value', 'REF123');

    cy.getByName('existing.hasManualRepaymentsCalculation').should('not.be.checked');

    cy.getByName('proposed.amountFinanced').should('have.value', '2,000,000');
    cy.getByName('proposed.product').should('have.value', 'Other');
    cy.getByName('proposed.lender').should('have.value', 'ANZ');
    cy.getByName('proposed.term').should('have.value', '60');
    cy.getByName('proposed.repaymentType').should('have.value', 'Principal And Interest');
    cy.getByName('proposed.interestRate').should('have.value', '4');
    cy.getByName('proposed.interestRateBuffer').should('have.value', '4');

    cy.getByName('proposed.hasManualRepaymentsCalculation').should('be.checked');
    cy.getByName('proposed.manualMonthlyRepayment').should('have.value', '40,000');
    cy.getByName('proposed.manualAnnualRepayment').should('have.value', '480,000');
    cy.getByName('proposed.manualBufferedMonthlyRepayment').should('have.value', '58,000');
    cy.getByName('proposed.manualBufferedAnnualRepayment').should('have.value', '600,000');

    cy.getByName('useOfFunds').should('have.value', 'Purchase of commercial equipment.');
  });

  it('interacts with the facility form', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.getByName('existing.amountFinanced').clear().type('123');
    cy.autocomplete('existing.product', Object.values(EnumsCommercialLendingProduct));
    cy.getByName('existing.lender').clear().type('Super Bank');
    cy.getByName('existing.term').clear().type('54');
    cy.autocomplete('existing.repaymentType', Object.values(EnumsCommercialLendingRepaymentType));
    cy.getByName('existing.interestRate').clear().type('1.2');
    cy.getByName('existing.interestRateBuffer').clear().type('2.4');
    cy.getByName('existing.loanReference').clear().type('LOAN456');

    cy.getByName('proposed.amountFinanced').clear().type('124');
    cy.getByName('proposed.product').should('be.disabled');
    cy.getByName('proposed.lender').should('be.disabled');
    cy.getByName('proposed.term').clear().type('54');
    cy.autocomplete('proposed.repaymentType', Object.values(EnumsCommercialLendingRepaymentType));
    cy.getByName('proposed.interestRate').clear().type('1.2');
    cy.getByName('proposed.interestRateBuffer').clear().type('2.4');

    cy.getByName('useOfFunds').clear().type('This is the use of funds.');
  });

  it('handles manual repayments', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.getByName('existing.hasManualRepaymentsCalculation').check();
    cy.getByName('proposed.hasManualRepaymentsCalculation').check();

    cy.getByName('existing.manualMonthlyRepayment').clear().type('111');
    cy.getByName('existing.manualAnnualRepayment').clear().type('222');
    cy.getByName('existing.manualBufferedMonthlyRepayment').clear().type('333');
    cy.getByName('existing.manualBufferedAnnualRepayment').clear().type('444');

    cy.getByName('proposed.manualMonthlyRepayment').clear().type('111');
    cy.getByName('proposed.manualAnnualRepayment').clear().type('222');
    cy.getByName('proposed.manualBufferedMonthlyRepayment').clear().type('333');
    cy.getByName('proposed.manualBufferedAnnualRepayment').clear().type('444');
  });

  it('handles calculated repayments', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.getByName('existing.hasManualRepaymentsCalculation').uncheck();
    cy.getByName('proposed.hasManualRepaymentsCalculation').uncheck();
    cy.letItCook();

    cy.getByData('existing-calculated-monthly-repayment').should('contain.text', '$8,763.89');
    cy.getByData('existing-calculated-annual-repayment').should('contain.text', '$14,383.98');
    cy.getByData('existing-calculated-buffered-monthly-repayment').should('contain.text', '$9,666.40');
    cy.getByData('existing-calculated-buffered-annual-repayment').should('contain.text', '$30,937.86');

    cy.getByData('proposed-calculated-monthly-repayment').should('contain.text', '$36,833.01');
    cy.getByData('proposed-calculated-annual-repayment').should('contain.text', '$88,403.69');
    cy.getByData('proposed-calculated-buffered-monthly-repayment').should('contain.text', '$40,552.83');
    cy.getByData('proposed-calculated-buffered-annual-repayment').should('contain.text', '$161,595.90');
  });

  it('adds and removes securities on the facility', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    // Add security.
    cy.autocomplete('addSecurity', [
      'Scaffolding - Gary Smith',
      'Work Vehicles - Smith Scaffolding',
      'Undisclosed - Smith Scaffolding',
    ]);

    // Removes security.
    cy.getByData('facilities-securities-table').within(() => {
      cy.getByData('remove-security').first().click();
      cy.getByData('remove-security').first().click();
      cy.getByData('remove-security').first().click();
      cy.getByData('remove-security').first().click();
      cy.getByData('remove-security').first().click();
      cy.contains('No attached securities.').should('exist');
    });
  });

  it('creates a security on the facility', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.clickButton('Create Security');
    cy.getByData('save-security-drawer').within(() => {
      cy.getByName('description').clear().type('This is the security description.');
      cy.getByName('comments').clear().type('This is the security comments.');
    });
    cy.autocomplete('owners', [
      'Smith Scaffolding',
      'Smith Scaffolding HR',
      'Smith Backup Scaffolding',
      'Smith & Smith Scaffolding',
      'Gary Smith',
      'Jenny Smith',
      'Barry Smith',
      'George Smith',
    ]);
    cy.clickByName('owners');
    cy.contains('li', 'Smith Scaffolding').click();
    cy.getByData('save-security-drawer').within(() => {
      cy.clickButton('Save');
    });
  });

  it('updates a security on the facility', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.autocomplete('addSecurity', ['Scaffolding - Gary Smith']);
    cy.getByData('facilities-securities-table').within(() => {
      cy.get('tbody tr').first().click();
    });
    cy.getByData('save-security-drawer').within(() => {
      cy.getByName('description').clear().type('This is the security description.');
      cy.getByName('comments').clear().type('This is the security comments.');
    });
    cy.autocomplete('owners', [
      'Smith Scaffolding',
      'Smith Scaffolding HR',
      'Smith Backup Scaffolding',
      'Smith & Smith Scaffolding',
      'Gary Smith',
      'Jenny Smith',
      'Barry Smith',
      'George Smith',
    ]);
    cy.clickByName('owners');
    cy.contains('li', 'Smith Scaffolding').click();
    cy.getByData('save-security-drawer').within(() => {
      cy.clickButton('Save');
    });
  });

  it('deletes a security on the facility', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.getByData('facilities-securities-table').within(() => {
      cy.get('tbody tr').first().click();
    });
    cy.getByData('save-security-drawer').within(() => {
      cy.clickButton('Delete');
    });
    cy.getByData('primary-action').click();
  });

  it('changes the facility type', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.clickButton('Setup');
    cy.getByData('facility-setup-drawer').within(() => {
      cy.contains('Existing facility to be paid out').click();
      cy.contains('Save').click();
    });
    cy.contains('h4', 'Existing Facility').should('exist');
  });

  it('saves the facility', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.containsExact('Save').click();
    cy.contains('h2', 'Business Lending Facilities').should('exist');
    cy.contains('F2').click();
  });

  it('deletes the facility', () => {
    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/scenarios/${commercialScenario.get.id}/${entity.get.id}/facilities/${facility.get.newAndExisting.id}`
    );

    cy.clickButton('Delete');
    cy.contains('Are you sure you want to delete this facility?').should('exist');
    cy.getByData('primary-action').click();
    cy.contains('h2', 'Business Lending Facilities').should('exist');
  });
});
