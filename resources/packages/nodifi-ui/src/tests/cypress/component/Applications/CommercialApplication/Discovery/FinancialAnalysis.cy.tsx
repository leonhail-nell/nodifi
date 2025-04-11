import { application, roleTree } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { HttpResponse, http } from 'msw';

describe('Financial analysis', () => {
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

    const roleTreeId = roleTree.get.structures.at(0)?.id;

    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/discovery/role-tree/${roleTreeId}/${roleTreeId}/financial-analysis/profitability`
    );
  });

  it('can render and save the profitability page without navigating to next page', () => {
    cy.contains('h2', 'Profitability').should('exist');
    cy.clickByData('profitabilityCharts.revenueGrowth');
    cy.clickByData('profitabilityCharts.grossProfitMargin');
    cy.clickByData('profitabilityCharts.netProfitMargin');
    cy.clickByData('profitabilityCharts.ebitda');
    cy.clickByData('profitabilityCharts.returnOnTotalAssets');
    cy.clickByData('profitabilityCharts.returnOnTotalEquity');
    cy.textBoxField('profitabilityComments').clear().type('Sample Comments');
    cy.clickByData('primaryAction');
    cy.contains('Successfully Saved').should('exist');
    cy.contains('h2', 'Profitability').should('exist');
  });

  it('can render and save the cash flow page', () => {
    cy.clickByData('cash-flow-tab').click();
    cy.contains('h2', 'Cash Flow').should('exist');
    cy.clickByData('cashFlowCharts.receivableDays');
    cy.clickByData('cashFlowCharts.inventoryDays');
    cy.clickByData('cashFlowCharts.payableDays');
    cy.clickByData('cashFlowCharts.workingCapitalDays');
    cy.textBoxField('cashFlowComments').clear().type('Sample Comments');
    cy.clickByData('primaryAction');
    cy.contains('Successfully Saved').should('exist');
    cy.contains('h2', 'Cash Flow').should('exist');
  });

  it('can render and save the funding and debt servicing page', () => {
    cy.clickByData('funding-debt-servicing-tab').click();
    cy.contains('h2', 'Funding and Debt Servicing').should('exist');
    cy.clickByData('fundingAndServicingCharts.debtToAssets');
    cy.clickByData('fundingAndServicingCharts.debtToEquity');
    cy.clickByData('fundingAndServicingCharts.debtToEbitda');
    cy.clickByData('fundingAndServicingCharts.interestCover');
    cy.textBoxField('fundingAndServicingComments').clear().type('Sample Comments');
    cy.clickByData('primaryAction');
    cy.contains('Successfully Saved').should('exist');
    cy.contains('h2', 'Funding and Debt Servicing').should('exist');
  });

  it('can render and save the business value page', () => {
    cy.clickByData('business-value-tab').click();
    cy.contains('h2', 'Business Value').should('exist');
    cy.textBoxField('businessValue').clear().type('Sample data');
    cy.clickByData('primaryAction');
    cy.contains('Successfully Saved').should('exist');
    cy.contains('h2', 'Business Value').should('exist');
  });

  it('can render and save the industry analysis page', () => {
    cy.clickByData('industry-analysis-tab').click();
    cy.contains('h2', 'Industry Analysis').should('exist');
    cy.textBoxField('industryAnalysis').clear().type('Sample data');
    cy.clickByData('primaryAction');
    cy.contains('Successfully Saved').should('exist');
    cy.contains('h2', 'Industry Analysis').should('exist');
  });

  it('can render and save the observations page', () => {
    cy.clickByData('observations-tab').click();
    cy.contains('h2', 'Observations').should('exist');
    cy.textBoxField('observations').clear().type('Sample data');
    cy.clickByData('primaryAction');
    cy.contains('Successfully Saved').should('exist');
    cy.contains('h2', 'Observations').should('exist');
  });
});
