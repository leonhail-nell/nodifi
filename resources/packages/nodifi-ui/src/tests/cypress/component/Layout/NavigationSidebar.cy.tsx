import { applicationRoutes } from '@/routes';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Navigation Sidebar', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: applicationRoutes,
      initialRoute: `/v2/applications/${application.get.guid}/${application.get.applicationFormType}`,
    });
  });

  afterEach(() => {
    cy.resetWorker();
  });

  it('shows the correct sidebar for a consumer asset application', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
          applicantType: NodifiEnumApplicantType.Person,
          applicationFormType: EnumsApplicationsApplicationFormType.Individual,
          isCommercial: false,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
    ]);

    cy.contains('Preferences & Priorities').should('exist');
    cy.contains('People').should('exist');
    cy.contains('Income').should('exist');
    cy.contains('Assets & Liabilities').should('exist');
    cy.contains('Expenses').should('exist');
    cy.contains('References').should('exist');
    cy.contains('Exit').should('exist');
  });

  it('shows the correct sidebar for a commercial asset application', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unsecured,
          },
        });
      }),
    ]);
    cy.contains('Entity Structure').should('exist');
    cy.contains('References').should('exist');
    cy.contains('Exit').should('exist');
  });

  it('shows the correct sidebar for a commercial lending application', () => {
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

    cy.contains('Enquiry').should('exist');
    cy.contains('Discovery').should('exist');
    cy.contains('Feasibility').should('exist');
    cy.contains('Scenarios').should('exist');
    cy.contains('Credit Papers').should('exist');
    cy.contains('Bugs & Feedback').should('exist');
    cy.contains('Exit').should('exist');
  });
});
