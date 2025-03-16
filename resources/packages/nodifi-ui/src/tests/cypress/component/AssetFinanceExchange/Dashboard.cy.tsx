import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, referral } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Asset Finance Exchange - Dashboard', () => {
  beforeEach(() => {
    cy.mountRouterComponentForAfx({
      containerProps: {
        sx: {
          maxWidth: '100vw !important',
          height: '100vh',
        },
      },
    });
    cy.navigateTo(`/dashboard`);
  });

  it('shows the dashboard with a summary and deals available', () => {
    cy.contains('h2', 'Dashboard').should('exist');

    cy.contains('h2', 'Deal Overview').should('exist');
    cy.contains('h3', 'Deals').should('exist');

    cy.contains('body', 'Submitted').should('exist');
    cy.contains('body', 'Active').should('exist');
    cy.contains('body', 'Settled').should('exist');

    cy.getByData('dashboard-table').within(() => {
      cy.get('tbody').children().should('have.length', 3);

      cy.get('tbody > tr')
        .eq(0)
        .within(() => {
          cy.contains('p', 'John Doe').should('exist');
          cy.contains('p', 'Yes').should('exist');
          cy.contains('p', '$12,345.00').should('exist');
          cy.contains('p', '10/02/2025').should('exist');
          cy.contains('p', 'APPS.071985').should('exist');
          cy.contains('p', 'LMG Asset Finance').should('exist');
          cy.contains('p', 'Co-Pilot').should('exist');
          cy.contains('span', 'Draft').should('exist');
        });

      cy.get('tbody > tr')
        .eq(1)
        .within(() => {
          cy.contains('p', 'Test User').should('exist');
          cy.contains('p', 'No').should('exist');
          cy.contains('p', '$12,345.00').should('exist');
          cy.contains('p', '10/02/2025').should('exist');
          cy.contains('p', 'APPS.071985').should('exist');
          cy.contains('p', 'LMG Asset Finance').should('exist');
          cy.contains('p', 'Referral').should('exist');
          cy.contains('span', 'Review').should('exist');
        });

      cy.get('tbody > tr')
        .eq(2)
        .within(() => {
          cy.contains('p', 'Jane Doe').should('exist');
          cy.contains('p', 'Yes').should('exist');
          cy.contains('p', '$12,345.00').should('exist');
          cy.contains('p', '10/02/2025').should('exist');
          cy.contains('p', 'APPS.071985').should('exist');
          cy.contains('p', 'LMG Asset Finance').should('exist');
          cy.contains('p', 'Referral').should('exist');
          cy.contains('span', 'Closed Won').should('exist');
        });
    });
  });

  it('shows the dashboard with the ability to navigate to a business co-pilot application', () => {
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

    cy.contains('h2', 'Dashboard').should('exist');

    cy.contains('h2', 'Deal Overview').should('exist');
    cy.contains('h3', 'Deals').should('exist');

    cy.contains('body', 'Submitted').should('exist');
    cy.contains('body', 'Active').should('exist');
    cy.contains('body', 'Settled').should('exist');

    cy.getByData('dashboard-table').within(() => {
      cy.get('tbody').children().should('have.length', 3);

      cy.get('tbody > tr')
        .eq(0)
        .within(() => {
          cy.contains('p', 'John Doe').should('exist');
          cy.contains('p', 'Yes').should('exist');
          cy.contains('p', '$12,345.00').should('exist');
          cy.contains('p', '10/02/2025').should('exist');
          cy.contains('p', 'APPS.071985').should('exist');
          cy.contains('p', 'LMG Asset Finance').should('exist');
          cy.contains('p', 'Co-Pilot').should('exist');
          cy.contains('span', 'Draft').should('exist');
        })
        .click();
    });

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');
    cy.contains('h4', 'Co-Pilot Referral').should('exist');
    cy.contains('h6', NodifiEnumValuesApplicationStatus.Draft).should('exist');
  });

  it('shows the dashboard with the ability to navigate to a referral', () => {
    cy.worker([
      http.get(`http://localhost/partner-portal/referrals/:id`, () => {
        return HttpResponse.json(referral.get.tickFlick);
      }),
    ]);

    cy.contains('h2', 'Dashboard').should('exist');

    cy.contains('h2', 'Deal Overview').should('exist');
    cy.contains('h3', 'Deals').should('exist');

    cy.contains('body', 'Submitted').should('exist');
    cy.contains('body', 'Active').should('exist');
    cy.contains('body', 'Settled').should('exist');

    cy.getByData('dashboard-table').within(() => {
      cy.get('tbody').children().should('have.length', 3);

      cy.get('tbody > tr')
        .eq(1)
        .within(() => {
          cy.contains('p', 'Test User').should('exist');
          cy.contains('p', 'No').should('exist');
          cy.contains('p', '$12,345.00').should('exist');
          cy.contains('p', '10/02/2025').should('exist');
          cy.contains('p', 'APPS.071985').should('exist');
          cy.contains('p', 'LMG Asset Finance').should('exist');
          cy.contains('p', 'Referral').should('exist');
          cy.contains('span', 'Review').should('exist');
        })
        .click();
    });

    cy.contains('h2', 'Referral Details').should('exist');
    cy.contains('h4', 'Lending Requirements').should('exist');
    cy.contains('h4', 'Client Details').should('exist');
  });
});
