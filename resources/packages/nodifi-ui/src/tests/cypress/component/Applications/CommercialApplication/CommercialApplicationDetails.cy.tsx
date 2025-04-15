import { application, businessEntities, structure } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { format } from 'date-fns';
import { HttpResponse, http } from 'msw';
import { DateFormat } from '../../../../../constants';

describe('Commercial application details', () => {
  beforeEach(() => cy.navigateTo(`/v2/applications/${application.get.guid}/entities`));

  it('can view business application and navigate between different tabs', () => {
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

    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Feasibility').should('exist');
    cy.get('a').contains('Credit Papers').should('exist');
    cy.get('span').contains('Documents').should('exist');

    cy.contains('Primary Entity').should('exist');
    cy.getByData('rf__node-267795914533191680').should('exist');
    cy.getByData('rf__node-267795914533191680').click();
    cy.contains('Details').should('exist');
    cy.getByData('business-details-section')
      .should('exist')
      .within(() => {
        cy.contains('p', 'ABN').should('exist');
        cy.contains('p', businessEntities.get.partnership.businessDetails.abn).should('exist');

        cy.contains('p', 'ABN Registration Date').should('exist');
        cy.contains(
          'p',
          format(businessEntities.get.partnership.businessDetails.abnRegistrationDate, DateFormat.DAY_MONTH_YEAR)
        ).should('exist');

        cy.contains('p', 'GST Registration Date').should('exist');
        cy.contains(
          'p',
          format(businessEntities.get.partnership.businessDetails.gstRegistrationDate, DateFormat.DAY_MONTH_YEAR)
        ).should('exist');

        cy.contains('p', 'Nature of Business').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'Registered Business Name').should('exist');
        cy.contains('p', businessEntities.get.partnership.businessDetails.registeredBusinessName).should('exist');

        cy.contains('p', 'Address').should('exist');
        cy.contains('p', businessEntities.get.partnership.businessDetails.fullAddress).should('exist');

        cy.getByData('parts-table').should('exist');
        cy.getByData('parts-table')
          .find('tbody')
          .find('tr')
          .should('have.length', businessEntities.get.partnership.businessChildren.partners.length);
      });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/*`, () => {
        return HttpResponse.json(structure.get.company);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/business-entities/business/*`, () => {
        return HttpResponse.json(businessEntities.get.company);
      }),
    ]);
    cy.clickButton('Back');

    cy.getByData('rf__node-267865377420996608').should('exist');
    cy.getByData('rf__node-267865377420996608').click();

    cy.contains('Details').should('exist');
    cy.getByData('business-details-section')
      .should('exist')
      .within(() => {
        cy.contains('p', 'ABN').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'ABN Registration Date').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'GST Registration Date').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'Nature of Business').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'Registered Business Name').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'Address').should('exist');
        cy.contains('p', '-').should('exist');

        cy.getByData('parts-table').should('exist').should('have.length', 2);
        cy.getByData('parts-table').eq(0).contains('h4', 'Beneficial Owners').should('exist');
        cy.getByData('parts-table')
          .eq(0)
          .find('tbody')
          .find('tr')
          .should('have.length', businessEntities.get.company.businessChildren.beneficialOwners.length);

        cy.getByData('parts-table').eq(1).contains('h4', 'Directors').should('exist');
        cy.getByData('parts-table')
          .eq(1)
          .find('tbody')
          .find('tr')
          .should('have.length', businessEntities.get.company.businessChildren.directors.length);
      });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/*`, () => {
        return HttpResponse.json(structure.get.trustee);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/business-entities/business/*`, () => {
        return HttpResponse.json(businessEntities.get.trustee);
      }),
    ]);
    cy.clickButton('Back');

    cy.getByData('rf__node-267865442487226368').should('exist');
    cy.getByData('rf__node-267865442487226368').click();

    cy.contains('Details').should('exist');
    cy.getByData('business-details-section')
      .should('exist')
      .within(() => {
        cy.contains('p', 'ABN').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'ABN Registration Date').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'GST Registration Date').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'Nature of Business').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'Registered Business Name').should('exist');
        cy.contains('p', '-').should('exist');

        cy.contains('p', 'Address').should('exist');
        cy.contains('p', '-').should('exist');

        cy.getByData('parts-table').should('exist').should('have.length', 1);
        cy.getByData('parts-table').eq(0).contains('h4', 'Trustees').should('exist');
        cy.getByData('parts-table')
          .eq(0)
          .find('tbody')
          .find('tr')
          .should('have.length', businessEntities.get.trustee.businessChildren.trustees.length);
      });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/*`, () => {
        return HttpResponse.json(structure.get.partnership);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/business-entities/business/*`, () => {
        return HttpResponse.json(businessEntities.get.partnership);
      }),
    ]);
    cy.clickButton('Back');

    cy.get('span').contains('Feasibility').click();

    cy.get('span').contains('Credit Papers').click();
    cy.get('button').contains('Credit Paper').should('exist');
    cy.contains('p', 'Credit Paper').should('exist');

    cy.get('span').contains('Documents').click();
    cy.contains('Generate Document').should('not.exist');
    cy.contains('Your application file folders are still being set up.').should('exist');
  });

  it('still shows tab navigation when there is no primary entity', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json({
          hasConsolidatedGroup: false,
          consolidatedGroupName: '',
          financialScorecardId: '',
          structures: [],
        });
      }),
    ]);

    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Feasibility').should('exist');
    cy.get('a').contains('Credit Papers').should('exist');
    cy.get('span').contains('Documents').should('exist');

    cy.contains('h2', 'No Primary Entity Set').should('exist');
  });

  it('uses consolidated group name as the page title when it exists', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json({
          hasConsolidatedGroup: true,
          consolidatedGroupName: 'My first consolidated group',
          financialScorecardId: '',
          structures: [],
        });
      }),
    ]);

    cy.contains('My first consolidated group').should('exist');
  });
});
