import { applicationRoutes } from '@/routes';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Create commercial application', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: applicationRoutes,
      initialRoute: '/credit-paper/create',
    });
  });

  it('can create a commercial application', () => {
    createCreditPaper();
  });
});

export const createCreditPaper = () => {
  return cy.wrap(<></>).then(() => {
    cy.worker([
      http.post('http://localhost/applications', () => {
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

    cy.contains('New Credit Paper').should('exist');
    cy.contains('Application Owner').should('exist');
    cy.contains('Owner').should('exist');
    cy.contains('Group').should('exist');
    cy.contains('Create Application').should('exist');
  });
};
