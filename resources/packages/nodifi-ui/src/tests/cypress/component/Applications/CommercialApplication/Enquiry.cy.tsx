import { ApplicationErrorBoundary } from '@/components';
import { entityTypeOptions } from '@/constants';
import { NavigationProvider } from '@/providers';
import { ApplicationLoader, commercialLendingRoutes } from '@/routes';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, enquiry, entities, primaryEntity } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Enquiry', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: () => [
        {
          path: `v2/applications/:application`,
          errorElement: <ApplicationErrorBoundary />,
          children: [
            {
              element: <NavigationProvider />,
              children: [
                {
                  index: true,
                  element: <ApplicationLoader />,
                },
                ...commercialLendingRoutes(),
              ],
            },
          ],
        },
      ],
      initialRoute: `/v2/applications/${application.get.guid}/commercial/enquiry`,
    });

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

  it('can add a primary borrower', () => {
    cy.getByData('page-loader').should('not.exist');

    cy.letItCook();

    cy.getByData('page-borrower-button-change').should('not.exist');
    cy.getByData('page-borrower-button-set').should('exist').click({ force: true });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('Add Primary Entity');
    cy.autocomplete('entityType', [entityTypeOptions[0]]);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry`, () => {
        return HttpResponse.json({ ...enquiry.get, primaryBorrower: primaryEntity.get });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry/commercial-entities`, () => {
        return HttpResponse.json([entities.get.commercialEntity]);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.getByData('page-borrower-button-set').should('not.exist');
  });
});
