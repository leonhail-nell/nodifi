import { BaseProvider, NavigationProvider } from '@/providers';
import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType, NodifiEnumValuesLoanType } from '@/types/enums';
import { ApplicationDataFactory, LoanDataFactory, UserListDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { RouterProvider, createMemoryRouter } from 'react-router-dom';

const fixture = {
  commercialLendingApplication: {
    ...ApplicationDataFactory.create({
      applicationType: NodifiEnumValuesApplicationType.CommercialLending,
      applicantType: NodifiEnumApplicantType.Business,
      isCommercial: true,
    }),
    loan: LoanDataFactory.create({
      loanType: NodifiEnumValuesLoanType.Unknown,
    }),
  },
  consumerAssetApplication: {
    ...ApplicationDataFactory.create({
      applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
      applicantType: NodifiEnumApplicantType.Person,
      isCommercial: false,
    }),
    loan: LoanDataFactory.create({
      loanType: NodifiEnumValuesLoanType.AssetFinance,
    }),
  },
  commercialAssetApplication: {
    ...ApplicationDataFactory.create({
      applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
      applicantType: NodifiEnumApplicantType.Business,
      isCommercial: true,
    }),
    loan: LoanDataFactory.create({
      loanType: NodifiEnumValuesLoanType.Unsecured,
    }),
  },
};

const WrappedComponentCommercial = ({ guid }: { guid: string }) => {
  const routes = [
    {
      path: `/:application/commercial-lending/enquiry`,
      element: <NavigationProvider />,
    },
  ];

  const router = createMemoryRouter(routes, { initialEntries: [`/${guid}/commercial-lending/enquiry`] });

  return (
    <BaseProvider apiUrl={'http://localhost/'} token={''}>
      <RouterProvider router={router} />
    </BaseProvider>
  );
};

describe('Navigation Sidebar renders', () => {
  before(() => {
    cy.mockEndpoint([
      http.get('/users/current-user', () => {
        return HttpResponse.json(UserListDataFactory.create());
      }),
      http.get(`http://localhost/applications/${fixture.commercialLendingApplication.guid}`, () =>
        HttpResponse.json(fixture.commercialLendingApplication)
      ),
      http.get(`http://localhost/applications/${fixture.consumerAssetApplication.guid}`, () =>
        HttpResponse.json(fixture.consumerAssetApplication)
      ),
      http.get(`http://localhost/applications/${fixture.commercialAssetApplication.guid}`, () =>
        HttpResponse.json(fixture.commercialAssetApplication)
      ),
    ]);
  });

  it('correct credit paper root nav items', () => {
    cy.mount(<WrappedComponentCommercial guid={fixture.commercialLendingApplication.guid} />);

    cy.contains('Enquiry').should('exist');
    cy.contains('Discovery').should('exist');
    cy.contains('Feasibility').should('exist');
    cy.contains('Scenarios').should('exist');
    cy.contains('Credit Papers').should('exist');
    cy.contains('Bugs & Feedback').should('exist');
    cy.contains('Exit').should('exist');
  });

  const WrappedComponentConsumer = ({ guid }: { guid: string }) => {
    const routes = [
      {
        path: `/:application/individual/preferences-and-priorities`,
        element: <NavigationProvider />,
      },
    ];

    const router = createMemoryRouter(routes, {
      initialEntries: [`/${guid}/individual/preferences-and-priorities`],
    });

    return (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  it('correct consumer root nav items', () => {
    cy.mount(<WrappedComponentConsumer guid={fixture.consumerAssetApplication.guid} />);

    cy.contains('Preferences & Priorities').should('exist');
    cy.contains('People').should('exist');
    cy.contains('Income').should('exist');
    cy.contains('Assets & Liabilities').should('exist');
    cy.contains('Expenses').should('exist');
    cy.contains('References').should('exist');
    cy.contains('Exit').should('exist');
  });

  const WrappedComponentCommercialAsset = ({ guid }: { guid: string }) => {
    const routes = [
      {
        path: `/:application/business/entity-structure`,
        element: <NavigationProvider />,
      },
    ];

    const router = createMemoryRouter(routes, { initialEntries: [`/${guid}/business/entity-structure`] });

    return (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  it('correct commercial asset root nav items', () => {
    cy.mount(<WrappedComponentCommercialAsset guid={fixture.commercialAssetApplication.guid} />);

    cy.contains('Entity Structure').should('exist');
    cy.contains('References').should('exist');
    cy.contains('Exit').should('exist');
  });
});
