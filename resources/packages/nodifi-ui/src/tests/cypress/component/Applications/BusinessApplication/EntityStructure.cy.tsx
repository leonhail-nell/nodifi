import { application, business, currentUser, person, roleTree, structure } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { HttpResponse, http } from 'msw';

describe('Entity Structure', () => {
  it('can complete the Entity Structure step', () => {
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
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/business/entity-structure`);

    cy.contains('h6', 'Primary Entity').should('exist');
  });

  it('can access the equifax report drawer from a business entity', () => {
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
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/role-tree/${roleTree.get.structures.at(0)?.children.at(0)?.id}`,
        () => {
          return HttpResponse.json(structure.get.company);
        }
      ),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/businesses/${business.get.withAvailableReports.id}`,
        () => {
          return HttpResponse.json(business.get.withAvailableReports);
        }
      ),
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            defaultGroup: {
              ...currentUser.initial.user.defaultGroup,
              canUseEquifax: true,
            },
            features: {
              ...currentUser.initial.tenant.features,
              equifaxForApplications: true,
            },
          },
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/business/entity-structure`);

    cy.contains('h6', 'Primary Entity').should('exist');
    cy.contains('p', 'Company 1').should('exist').click();
    cy.clickButton('Equifax Reports');

    cy.contains('h3', 'Equifax Reports').should('exist');
    cy.contains('h6', 'Company File (Current)').should('exist');
    cy.contains('h6', 'Company Beneficial Ownership').should('exist');
    cy.clickButton('Close');
  });

  it('can access the equifax report drawer from an individual entity', () => {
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
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/role-tree/${roleTree.get.structures.at(0)?.children.at(3)?.id}`,
        () => {
          return HttpResponse.json(structure.get.director);
        }
      ),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/people/${person.get.withAvailableCommercialReports.id}`,
        () => {
          return HttpResponse.json(person.get.withAvailableCommercialReports);
        }
      ),
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            defaultGroup: {
              ...currentUser.initial.user.defaultGroup,
              canUseEquifax: true,
            },
            features: {
              ...currentUser.initial.tenant.features,
              equifaxForApplications: true,
            },
          },
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/business/entity-structure`);

    cy.contains('h6', 'Primary Entity').should('exist');
    cy.containsExact('Individual 1').click();
    cy.clickButton('Equifax Reports');

    cy.contains('h3', 'Equifax Reports').should('exist');
    cy.contains('h6', 'Equifax Apply').should('exist');
    cy.contains('h6', 'Equifax Commercial Apply').should('exist');
    cy.clickButton('Close');
  });
});
