import { equifaxReports } from '@/components';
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
    <BaseProvider apiUrl={'http://localhost/'} token={''}>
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
      http.get('http://localhost/equifax', () => {
        return HttpResponse.json(equifaxReports);
      }),
      http.get('http://localhost/equifax/group/check', () => {
        return HttpResponse.json({ enabled: false });
      }),
      http.patch('http://localhost/equifax/group/enable', () => {
        return HttpResponse.json({ enabled: true });
      }),
      http.patch('http://localhost/equifax/group/disable', () => {
        return HttpResponse.json({ enabled: false });
      }),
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

  it('renders with each navigation card visible for the Tools section', () => {
    cy.contains('Tools').should('exist');
    cy.get('#glassGuide').should('exist');
    cy.get('#abnLookup').should('exist');
    cy.get('#servicingCalculator').should('exist');
    cy.get('#equifaxReports').should('exist');
    cy.get('#payCalculator').should('exist');
    cy.get('#propertyDevelopmentFundingWorksheet').should('exist');
    cy.get('#weightedAverageLeaseCalculator').should('exist');
    cy.get('#statementOfPosition').should('exist');
    cy.get('#basCalculator').should('exist');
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

  it('can navigate to the equifax reports once its navigation card clicked', () => {
    cy.get('#equifaxReports').should('exist');
    cy.get('#equifaxReports').click();

    cy.contains('Reports').should('exist');
  });

  it('can navigate to the pay calculator once its navigation card clicked', () => {
    cy.get('#payCalculator').should('exist');
    cy.get('#payCalculator').click();

    cy.contains('Financial Year').should('exist');
    cy.contains('Pay Period Ending').should('exist');
    cy.contains('Pay Frequency').should('exist');
    cy.contains('Year To Date Income').should('exist');
  });

  it('can navigate to the property development funding worksheet once its navigation card clicked', () => {
    cy.get('#propertyDevelopmentFundingWorksheet').should('exist');
    cy.get('#propertyDevelopmentFundingWorksheet').click();

    cy.contains('Property Development Funding Worksheet').should('exist');
  });

  it('can navigate to the weighted average lease calculator once its navigation card clicked', () => {
    cy.get('#weightedAverageLeaseCalculator').should('exist');
    cy.get('#weightedAverageLeaseCalculator').click();

    cy.contains('Weighted Average Lease Expiry').should('exist');
  });

  it('can navigate to the statement of position once its navigation card clicked', () => {
    cy.get('#statementOfPosition').should('exist');
    cy.get('#statementOfPosition').click();

    cy.contains('Statement of Position').should('exist');
  });

  it('can navigate to the bas calculator once its navigation card clicked', () => {
    cy.get('#basCalculator').should('exist');
    cy.get('#basCalculator').click();

    cy.contains('BAS Profit Calculator').should('exist');
  });
});

describe('Accessibility of Cards', () => {
  const WrappedComponent = () => (
    <BaseProvider apiUrl={'http://localhost/'} token={''}>
      <MemoryRouter initialEntries={['/tools?embed="salesforce"']}>
        <NodifiTools />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/current-user', () => {
        const accessUser = userData;
        accessUser.tenant.features.serviceabilityCalculator = false;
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
});
