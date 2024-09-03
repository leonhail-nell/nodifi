import { EquifaxProductsData, equifaxReports } from '@/components';
import { useRouter } from '@/hooks';
import { BaseProvider } from '@/providers';
import { equifaxRoutes } from '@/routes';
import { Container } from '@mui/material';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';
import { equifaxPPSRMultipleResponseData, equifaxUserData } from './Equifax.fixtures';

describe('Equifax', () => {
  const WrappedComponent = () => {
    const router = useRouter(equifaxRoutes(), ['/equifax'], true);

    return (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(equifaxUserData);
      }),
      http.get('http://localhost/equifax', () => {
        return HttpResponse.json(equifaxReports);
      }),
      http.get('http://localhost/equifax/products', () => {
        return HttpResponse.json(EquifaxProductsData);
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
      http.post('http://localhost/equifax/ppsr', () => {
        return HttpResponse.json(equifaxPPSRMultipleResponseData);
      }),
      http.get('http://localhost/equifax/924826598103683072', () => {
        return HttpResponse.json(equifaxPPSRMultipleResponseData);
      }),
    ]);
  });

  beforeEach(() => {
    cy.mount(
      <Container sx={{ display: 'flex', height: '100vh' }}>
        <WrappedComponent />
      </Container>
    );
  });

  const enableEquifax = () => {
    cy.contains('Enable Equifax').click();
    cy.contains('Enable Equifax integration').click();
    cy.get('.MuiDrawer-modal').find('button').eq(2).click();
    cy.contains('Available Reports').should('exist');
    cy.contains('Report History').should('exist');
  };

  const fillUpCurrentAddress = () => {
    // cy.get('#currentAddress #addressFieldHelper button').click();
    cy.get('#currentAddress input[name="reportRequestDetails.currentAddress.unitNumber"]').type('12');
    cy.get('#currentAddress input[name="reportRequestDetails.currentAddress.streetNumber"]').type('4');
    cy.get('#currentAddress input[name="reportRequestDetails.currentAddress.streetName"]').type('Hunstman');
    cy.get('#currentAddress input[name="reportRequestDetails.currentAddress.streetType"]')
      .click()
      .then(() => {
        cy.contains('Access').click();
      });
    cy.get('#currentAddress input[name="reportRequestDetails.currentAddress.suburb"]').type('Pyrmont');

    cy.get('#currentAddress input[name="reportRequestDetails.currentAddress.state"]')
      .click()
      .then(() => {
        cy.contains('New South Wales').click();
      });
    cy.get('#currentAddress input[name="reportRequestDetails.currentAddress.postcode"]').type('2011');
  };

  const fillUpPersonalDetails = () => {
    cy.get('input[name="reportRequestDetails.firstGivenName"]').type('Matthew');
    cy.get('input[name="reportRequestDetails.otherGivenName"]').type('Eales');
    cy.get('input[name="reportRequestDetails.familyName"]').type('Hunt');
    cy.get('div[name="reportRequestDetails.gender"] button').eq(1).click();
    cy.get('input[name="reportRequestDetails.dateOfBirth"]').type('01/04/2006');
    cy.get('input[name="reportRequestDetails.driversLicenceNumber"]').type('758811G');
    cy.get('input[name="reportRequestDetails.employerName"]').type('DATA FISH PTY LTD');
  };

  it('renders the report tabs screen', () => {
    cy.contains('Welcome to Equifax Tools!').should('exist');
  });

  it('shows the enable equifax drawer and can enable equifax', () => {
    enableEquifax();
  });

  it('it disables One Score scorecard if Commercial + Consumer is checked in score-seeker report', () => {
    enableEquifax();
    cy.contains('Score Seeker').click();
    cy.get('input[name="scoreSeekerOptions.permissionType"][value="Commercial + Consumer"]').click();
    cy.get('input[name="scoreSeekerOptions.scorecardId"][value="One Score"]').should('be.disabled');
    cy.get('input[name="scoreSeekerOptions.permissionType"][value="Consumer + Commercial"]').click();
    cy.get('input[name="scoreSeekerOptions.scorecardId"][value="One Score"]').should('not.be.disabled');
  });

  it('it can submit score-seeker report', () => {
    enableEquifax();
    cy.contains('Score Seeker').click();

    cy.get('input[name="scoreSeekerOptions.accountTypeCode"]')
      .click()
      .then(() => {
        cy.contains('Buy Now Pay Later Facility').click();
      });
    cy.get('input[name="scoreSeekerOptions.enquiryAmount"]').type('1500');

    cy.get('input[name="scoreSeekerOptions.scorecardId"][value="One Score"]').click();
    cy.get('input[name="scoreSeekerOptions.scorecardId"][value="Veda 1.1"]').should('not.be.disabled');

    fillUpPersonalDetails();
    fillUpCurrentAddress();

    cy.contains('Run Report')
      .click()
      .then(() => {
        cy.contains('Retrieving Equifax Score Seeker Report for Matthew Hunt').should('exist');
      });
  });

  it('it shows file number field if file number report method is selected', () => {
    enableEquifax();
    cy.contains('Equifax Apply').click();
    cy.get('input[name="reportRequestDetails.firstGivenName"]').should('exist');
    cy.contains('File Number').click();
    cy.get('input[name="reportRequestDetails.firstGivenName"]').should('not.exist');
    cy.get('input[name="reportRequestDetails.fileNumber"]').should('be.visible');
  });

  it('it can submit consumer-apply report', () => {
    enableEquifax();
    cy.contains('Equifax Apply').click();
    cy.get('input[name="reportsApplyOptions.accountTypeCode"]')
      .click()
      .then(() => {
        cy.contains('Buy Now Pay Later Facility').click();
      });
    cy.get('input[name="reportsApplyOptions.enquiryAmount"]').type('1500');
    cy.get('input[name="reportsApplyOptions.consentAndReport"]').eq(0).click();
    cy.get('input[name="reportsApplyOptions.consentAndReport"]').eq(1).click();

    fillUpPersonalDetails();
    fillUpCurrentAddress();

    cy.contains('Run Report')
      .click()
      .then(() => {
        cy.contains('Retrieving Equifax Apply Report for Matthew Hunt').should('exist');
      });
  });

  it('it can submit commercial-apply report', () => {
    enableEquifax();
    cy.contains('Equifax Commercial Apply').click();

    cy.get('input[name="reportsApplyOptions.accountTypeCode"]')
      .click()
      .then(() => {
        cy.contains('Bridging Finance').click();
      });
    cy.get('input[name="reportsApplyOptions.enquiryAmount"]').type('1500');
    cy.get('input[name="reportsApplyOptions.consentAndReport"]').eq(0).click();

    fillUpPersonalDetails();
    fillUpCurrentAddress();

    cy.contains('Run Report')
      .click()
      .then(() => {
        cy.contains('Retrieving Equifax Commercial Apply Report for Matthew Hunt').should('exist');
      });
  });

  it('it can run ppsr search', () => {
    enableEquifax();
    cy.contains('PPSR Search').click();

    cy.get('input[name="numberType"]')
      .click()
      .then(() => {
        cy.contains('Motor Vehicle Manufacturers Number').click();
      });
    cy.get('input[name="searchTerm"]').type('201110200000613');

    cy.contains('Search PPSR')
      .click()
      .then(() => {
        cy.contains('240610-A094E-197A9').should('exist');
        cy.contains('JDAG100S000732580').should('exist');
      });
  });
});
