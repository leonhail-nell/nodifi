import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Asset Finance Exchange - Create Co-Pilot', () => {
  beforeEach(() => {
    cy.mountRouterComponentForAfx({
      containerProps: {
        sx: {
          maxWidth: '100vw !important',
          height: '100vh',
        },
      },
    });

    cy.navigateTo(`/create-copilot`);
  });

  it('shows the create co-pilot form which can be completed to redirect to the correct business enablement route', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Business,
          isCommercial: true,
          isCoPilot: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unsecured,
          },
          applicationUserContext: {
            ...application.get.applicationUserContext,
            isCoPilotReferredBy: true,
          },
        });
      }),
    ]);

    cy.contains('h2', 'New Co-Pilot Application').should('exist');

    cy.getByName('applicantType').within(() => {
      cy.contains('Individual Sole Trader').should('exist');
      cy.contains('Corporate Entity').should('exist').click();
    });

    cy.getByName('legalEntityName').should('exist').type('Test Legal Entity Name');

    cy.getByName('productType').within(() => {
      cy.contains('Secured').should('exist');
      cy.contains('Unsecured').should('exist').click();
    });

    cy.clickButton('Create Application');

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');
    cy.contains('h3', 'Business Application').should('exist');
    cy.contains('h4', 'Co-Pilot Referral').should('exist');
  });

  it('shows validation errors if no option is selected on the create co-pilot form and enforces names for both applicant types', () => {
    cy.contains('h2', 'New Co-Pilot Application').should('exist');

    cy.getByName('applicantType').within(() => {
      cy.contains('Individual Sole Trader').should('exist');
      cy.contains('Corporate Entity').should('exist');
    });

    cy.getByName('productType').within(() => {
      cy.contains('Secured').should('exist');
      cy.contains('Unsecured').should('exist');
    });

    cy.clickButton('Create Application');

    cy.contains('h2', 'New Co-Pilot Application').should('exist');
    cy.contains('Required').should('exist');

    cy.getByName('applicantType').within(() => {
      cy.contains('Individual Sole Trader').should('exist').click();
    });

    cy.getByName('productType').within(() => {
      cy.contains('Secured').should('exist').click();
    });

    cy.getByName('firstName').should('exist');
    cy.getByName('lastName').should('exist');

    cy.clickButton('Create Application');
    cy.contains('First Name is required').should('exist');
    cy.contains('Last Name is required').should('exist');

    cy.getByName('applicantType').within(() => {
      cy.contains('Corporate Entity').should('exist').click();
    });

    cy.getByName('legalEntityName').should('exist');

    cy.clickButton('Create Application');

    cy.contains('Legal Entity Name is required').should('exist');
  });
});
