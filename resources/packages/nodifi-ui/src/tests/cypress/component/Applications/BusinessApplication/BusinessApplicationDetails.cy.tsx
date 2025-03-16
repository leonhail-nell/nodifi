import {
  EnablementEnumsCoPilotStatus,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, currentUser, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Business application details', () => {
  it('can view business application and navigate between different tabs', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');

    cy.get('span').contains('Loan Details').should('exist');

    cy.contains('h3', 'Business Application').should('exist');
    cy.contains('h5', 'Primary Lender').should('exist');

    cy.get('span').contains('Entities').click();
    cy.contains('Primary Entity').should('exist');

    cy.get('span').contains('Securities').click();
    cy.contains('No securities found').should('exist');

    cy.get('span').contains('Documents').click();
    cy.contains('Your application file folders are still being set up.').should('exist');

    cy.get('span').contains('Quotes').click();
    cy.clickButton('Quote');
    cy.contains('h2', 'Add Quote').should('exist');
  });

  it('show the business application functionality for a co-pilot application with submit availability', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            defaultGroup: {
              ...currentUser.initial.user.defaultGroup,
              canSubmitCoPilot: true,
            },
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          status: NodifiEnumValuesApplicationStatus.Draft,
          isCommercial: true,
          isCoPilot: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
            financeForBusiness: true,
          },
          applicationUserContext: {
            ...application.get.applicationUserContext,
            isCoPilotReferredBy: true,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');
    cy.contains('h4', 'Co-Pilot Referral').should('exist');
    cy.contains('h6', NodifiEnumValuesApplicationStatus.Draft).should('exist');
    cy.contains('button', 'Submit To Lender').should('not.exist');
    cy.clickButton('Submit Co-Pilot');

    cy.get('[role="dialog"]')
      .should('exist')
      .within(() => {
        cy.contains('h6', 'Submit Co-Pilot').should('exist');
        cy.clickButton('Submit Co-Pilot');
      });

    cy.get('span').contains('Entities').click();
    cy.contains('Primary Entity').should('exist');

    cy.get('span').contains('Securities').click();
    cy.contains('No securities found').should('exist');

    cy.get('span').contains('Documents').click();
    cy.contains('Your application file folders are still being set up.').should('exist');

    cy.get('span').contains('Quotes').click();
    cy.clickButton('Quote');
    cy.contains('h2', 'Add Quote').should('exist');
  });

  it('show the locked business application for a submitted co-pilot when the viewing user is the referrer', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          status: NodifiEnumValuesApplicationStatus.Draft,
          coPilotStatus: EnablementEnumsCoPilotStatus.Submitted,
          isCommercial: true,
          isCoPilot: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
            financeForBusiness: true,
          },
          applicationUserContext: {
            isEditApplicationDisabled: true,
            isCoPilotReferredBy: true,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');
    cy.contains('h4', 'Co-Pilot Referral').should('exist');
    cy.contains('h6', EnablementEnumsCoPilotStatus.Submitted).should('exist');
    cy.contains('button', 'Submit To Lender').should('not.exist');
    cy.contains('button', 'Edit Application').should('be.disabled');

    cy.contains('This application is locked and can not been edited at this time.').should('exist');

    cy.clickButton('More').letItCook();

    cy.contains('Bugs and Feedback').should('exist').click();

    cy.contains('h6', 'Bugs and Feedback').should('exist');
    cy.clickButton('Cancel');

    cy.contains('button', 'Locked').should('not.exist');

    cy.get('span').contains('Entities').click();
    cy.contains('Primary Entity').should('exist');

    cy.get('span').contains('Securities').click();
    cy.contains('button', 'Security').should('be.disabled');
    cy.contains('No securities found').should('exist');

    cy.get('span').contains('Documents').click();
    cy.contains('Your application file folders are still being set up.').should('exist');

    cy.get('span').contains('Quotes').click();
    cy.clickButton('Quote');
    cy.contains('h2', 'Add Quote').should('exist');

    cy.contains('Loan Calculator').should('exist').click();
    cy.contains('button', 'Set Primary Preference').should('be.disabled');
  });

  it('show the locked business application for a submitted co-pilot when the viewing user is the owner', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          status: NodifiEnumValuesApplicationStatus.Review,
          coPilotStatus: EnablementEnumsCoPilotStatus.Submitted,
          locked: true,
          isCommercial: true,
          isCoPilot: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
            financeForBusiness: true,
          },
          applicationUserContext: {
            isEditApplicationDisabled: false,
            isCoPilotReferredBy: false,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');
    cy.contains('h4', 'Co-Pilot Referral').should('exist');
    cy.contains('h6', NodifiEnumValuesApplicationStatus.Review).should('exist');
    cy.contains('button', 'Submit To Lender').should('exist');
    cy.contains('button', 'Edit Application').should('not.be.disabled');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          status: NodifiEnumValuesApplicationStatus.Review,
          coPilotStatus: EnablementEnumsCoPilotStatus.Submitted,
          locked: false,
          isCommercial: true,
          isCoPilot: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
            financeForBusiness: true,
          },
          applicationUserContext: {
            isEditApplicationDisabled: false,
            isCoPilotReferredBy: false,
          },
        });
      }),
    ]);

    cy.clickButton('Locked');
    cy.contains('button', 'Unlocked').should('exist');

    cy.get('span').contains('Entities').click();
    cy.contains('Primary Entity').should('exist');

    cy.get('span').contains('Securities').click();
    cy.contains('button', 'Security').should('exist');
    cy.contains('No securities found').should('exist');

    cy.get('span').contains('Documents').click();
    cy.contains('Your application file folders are still being set up.').should('exist');

    cy.get('span').contains('Quotes').click();
    cy.clickButton('Quote');
    cy.contains('h2', 'Add Quote').should('exist');

    cy.contains('Loan Calculator').should('exist').click();
    cy.contains('button', 'Set Primary Preference').should('exist');
  });

  it('show the validation errors when trying to submit a co-pilot application', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            defaultGroup: {
              ...currentUser.initial.user.defaultGroup,
              canSubmitCoPilot: true,
            },
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          status: NodifiEnumValuesApplicationStatus.Draft,
          isCommercial: true,
          isCoPilot: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
            financeForBusiness: true,
          },
          applicationUserContext: {
            ...application.get.applicationUserContext,
            isCoPilotReferredBy: true,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/enablement/submit-copilot`, () => {
        return HttpResponse.json(
          {
            errors: {
              primaryBusinessLegalName: ['Primary business legal name'],
            },
          },
          { status: 422 }
        );
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');
    cy.contains('h4', 'Co-Pilot Referral').should('exist');
    cy.contains('h6', NodifiEnumValuesApplicationStatus.Draft).should('exist');
    cy.contains('button', 'Submit To Lender').should('not.exist');
    cy.contains('Submit Co-Pilot').should('exist').click();

    cy.get('[role="dialog"]')
      .should('exist')
      .within(() => {
        cy.contains('h6', 'Submit Co-Pilot').should('exist');
        cy.clickButton('Submit Co-Pilot');
      });

    cy.contains('p', 'Failed to submit.').should('exist');
    cy.contains('li', 'Primary Business Legal Name').should('exist');
  });
});
