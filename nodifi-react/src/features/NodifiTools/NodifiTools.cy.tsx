import { BaseProvider } from '@/providers';
import { http, HttpResponse } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import {
  connectorsData,
  entitySearchData,
  generateAppFromSKYCData,
  generateSKYCData,
  individualSKYCData,
  initialData,
  userData,
} from '../SimpleKYC/SimpleKYC.fixtures';
import { NodifiTools } from './NodifiTools.component';

describe('NodifiTools SalesForce Embed', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <MemoryRouter initialEntries={['/tools?embed="salesforce"']}>
        <NodifiTools />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(userData);
      }),
    ]);
  });

  beforeEach(() => {
    return cy.mount(<WrappedComponent />);
  });

  it('renders with each navigation card visible for the Broker Hub section', () => {
    cy.contains('Broker Hub').should('exist');
    cy.get('#assetFinanceLink').should('exist');
    cy.get('#commercialFinanceLink').should('exist');
    cy.get('#lenderResoucesLink').should('exist');
    cy.get('#brokerResources').should('exist');
  });

  it('renders with each navigation card visible for the Account Management section', () => {
    cy.contains('Account Management').should('exist');
    cy.get('#editMyAccount').should('exist');
  });
});

describe('NodifiTools', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <MemoryRouter initialEntries={['/tools']}>
        <NodifiTools />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(userData);
      }),
      http.get(`http://localhost/connectors?users[]=3`, () => {
        return HttpResponse.json(connectorsData);
      }),
      http.get('http://localhost/kyc?filter[per_page]=20', () => {
        return HttpResponse.json(initialData);
      }),
      http.get('http://localhost/kyc/1C5vU1AdKfXh4BJxkraJ9J', () => {
        return HttpResponse.json(individualSKYCData);
      }),
      http.post('http://localhost/kyc/search', () => {
        return HttpResponse.json(entitySearchData);
      }),
      http.post('http://localhost/kyc/1ByrcUPpkpFvSsXTwY8jh3/applications', () => {
        return HttpResponse.json(generateAppFromSKYCData);
      }),
      http.post('http://localhost/kyc', () => {
        return HttpResponse.json(generateSKYCData);
      }),
    ]);
  });

  beforeEach(() => {
    return cy.mount(<WrappedComponent />);
  });

  it('does not render the Broker Hub section if not embed', () => {
    cy.contains('Broker Hub').should('not.exist');
    cy.get('#assetFinanceLink').should('not.exist');
    cy.get('#commercialFinanceLink').should('not.exist');
    cy.get('#lenderResoucesLink').should('not.exist');
    cy.get('#brokerResources').should('not.exist');
  });

  it('does not render the Account Management section if not embed', () => {
    cy.contains('Account Management').should('not.exist');
    cy.get('#editMyAccount').should('not.exist');
  });

  it('renders with each navigation card visible for the General Tools section', () => {
    cy.contains('General Tools').should('exist');
    cy.get('#quoteTool').should('exist');
    cy.get('#abnLookup').should('exist');
    cy.get('#glassGuide').should('exist');
  });

  it('renders with each navigation card visible for the Consumer Lending section', () => {
    cy.contains('Consumer Lending').should('exist');
    cy.get('#servicingCalculator').should('exist');
    cy.get('#payCalculator').should('exist');
  });

  it('renders with each navigation card visible for the Commercial Tools section', () => {
    cy.contains('Commercial Tools').should('exist');
    cy.get('#simpleKyc').should('exist');
  });

  it('can navigate to the glassguide once its navigation card clicked', () => {
    cy.get('#glassGuide').should('exist');
    cy.get('#glassGuide').click();

    cy.contains('Year').should('exist');
    cy.contains('Manufacturer').should('exist');
    cy.contains('Model').should('exist');
    cy.contains('Variant').should('exist');
    cy.contains('Select Vehicle').should('exist');
  });

  it('can navigate to the quote tool once navigation card clicked', () => {
    cy.get('#quoteTool').should('exist');
    cy.get('#quoteTool').click();

    cy.contains('Quote Estimates').should('exist');
    cy.contains('Quote Wizard').should('exist');
  });

  it('can navigate to the pay calculator once its navigation card clicked', () => {
    cy.get('#payCalculator').should('exist');
    cy.get('#payCalculator').click();

    cy.contains('Financial Year Start').should('exist');
    cy.contains('Pay Period Ending').should('exist');
    cy.contains('Pay Frequency').should('exist');
    cy.contains('Year To Date Income').should('exist');
  });

  it('can navigate to the abn lookup once navigation card clicked', () => {
    cy.get('#abnLookup').should('exist');
    cy.get('#abnLookup').click();

    cy.contains('ABN Lookup').should('exist');
    cy.get('#SearchField').should('have.value', '');
  });

  it('can navigate to the servicing calculator once navigation card clicked', () => {
    cy.get('#servicingCalculator').should('exist');
    cy.get('#servicingCalculator').click();

    cy.contains('Number of Applicants').should('exist');
    cy.contains('Relationship Status').should('exist');
    cy.contains('Number of Dependants').should('exist');
    cy.contains('Residential Status').should('exist');
  });

  it('can navigate to the simple kyc once navigation card clicked', () => {
    cy.get('#simpleKyc').should('exist');
    cy.get('#simpleKyc').click();

    cy.contains('Simple KYC').should('exist');
    cy.contains('Report').should('exist');
  });
});

describe('Accessibility of Cards', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <MemoryRouter initialEntries={['/tools']}>
        <NodifiTools />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/current-user', () => {
        const accessUser = userData;
        accessUser.tenant.features.serviceabilityCalculator = false;
        accessUser.user.userSettings.canSelectQuote = false;
        return HttpResponse.json(accessUser);
      }),
    ]);
  });

  beforeEach(() => {
    return cy.mount(<WrappedComponent />);
  });

  it('hides the servicibility navigation card if not enabled for user', () => {
    cy.get('#servicingCalculator').should('not.exist');
  });

  it('hides the quotes navigation card if not enabled for user', () => {
    cy.get('#quoteTool').should('not.exist');
  });
});
