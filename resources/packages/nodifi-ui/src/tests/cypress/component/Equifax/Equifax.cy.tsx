import { currentUser } from '@cy/fixtures';
import { EquifaxEnumsFormRequestPermissionType } from '@nodifi/types';
import { http, HttpResponse } from 'msw';
import {
  EquifaxConsumerAccountTypeOptions,
  EquifaxGenderOptions,
  EquifaxStateOptions,
  EquifaxStreetTypeOptions,
} from '../../../../constants';

describe('Equifax', () => {
  beforeEach(() => {
    cy.navigateTo('/equifax');

    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            userSettings: {
              ...currentUser.initial.user.userSettings,
              canViewGroups: true,
            },
            defaultGroup: {
              ...currentUser.initial.user.defaultGroup,
              canUseEquifax: true,
            },
          },
        });
      }),
    ]);
  });

  const enableEquifax = () => {
    cy.clickButton('Enable Equifax');
    cy.contains('span', 'Enable Equifax integration').click();
    cy.contains('button', 'Cancel').should('exist');
    cy.contains('button', 'Enable Integration').should('exist');
    cy.clickButton('Enable Integration');
    cy.contains('button', 'Available Reports').should('exist');
    cy.contains('button', 'Report History').should('exist');
    cy.clickButton('Available Reports');
  };

  const personalDetails = () => {
    cy.getByName('reportRequestDetails.firstGivenName').clear().type('Matthew');
    cy.getByName('reportRequestDetails.otherGivenName').clear().type('Eales');
    cy.getByName('reportRequestDetails.familyName').clear().type('Hunt');
    cy.radioByName(
      'reportRequestDetails.gender',
      EquifaxGenderOptions.map((option) => option.label)
    );
    cy.getByName('reportRequestDetails.dateOfBirth').clear().type('01/04/2006');
    cy.getByName('reportRequestDetails.driversLicenceNumber').clear().type('758811G');
    cy.getByName('reportRequestDetails.employerName').clear().type('DATA FISH PTY LTD');
  };

  const currentAddress = () => {
    cy.getByName('reportRequestDetails.currentAddress.unitNumber').clear().type('12');
    cy.getByName('reportRequestDetails.currentAddress.streetNumber').clear().type('4');
    cy.getByName('reportRequestDetails.currentAddress.streetName').clear().type('Hunstman');
    cy.autocomplete('reportRequestDetails.currentAddress.streetType', EquifaxStreetTypeOptions);
    cy.getByName('reportRequestDetails.currentAddress.suburb').clear().type('Pyrmont');
    cy.autocomplete('reportRequestDetails.currentAddress.state', EquifaxStateOptions);
    cy.getByName('reportRequestDetails.currentAddress.postcode').clear().type('2011');
  };

  it('renders the report tabs screen', () => {
    cy.contains('h2', 'Welcome to Equifax Tools!').should('exist');
  });

  it('shows the enable equifax drawer and can enable equifax', () => {
    enableEquifax();
  });

  it('it disables One Score scorecard if Commercial + Consumer is checked in score-seeker report', () => {
    enableEquifax();

    cy.clickByData('equifax-report-card-Score Seeker');

    cy.checkboxByName('scoreSeekerOptions.permissionType', [EquifaxEnumsFormRequestPermissionType.CommercialConsumer]);
    cy.getByName('scoreSeekerOptions.scorecardId').eq(0).should('be.disabled');

    cy.checkboxByName('scoreSeekerOptions.permissionType', [EquifaxEnumsFormRequestPermissionType.ConsumerCommercial]);
    cy.getByName('scoreSeekerOptions.scorecardId').eq(0).should('not.be.disabled');
  });

  it('it can submit score-seeker report', () => {
    enableEquifax();

    cy.clickByData('equifax-report-card-Score Seeker');

    cy.autocomplete(
      'scoreSeekerOptions.accountTypeCode',
      EquifaxConsumerAccountTypeOptions.map((option) => option.label)
    );
    cy.autocomplete('scoreSeekerOptions.accountTypeCode', ['Buy Now Pay Later Facility']);

    cy.getByName('scoreSeekerOptions.enquiryAmount').clear().type('1500');

    cy.getByName('scoreSeekerOptions.scorecardId').eq(3).should('be.disabled');
    cy.getByName('scoreSeekerOptions.scorecardId').eq(0).should('not.be.disabled');

    personalDetails();
    currentAddress();

    cy.clickButton('Run Report').then(() => {
      cy.contains('Retrieving Equifax Score Seeker Report for Matthew Hunt').should('exist');
    });
  });

  it('it shows file number field if file number report method is selected', () => {
    enableEquifax();

    cy.clickByData('equifax-report-card-Equifax Apply');
    cy.getByName('reportRequestDetails.firstGivenName').should('exist');

    cy.clickButton('File Number');
    cy.getByName('reportRequestDetails.firstGivenName').should('not.exist');
    cy.getByName('reportRequestDetails.fileNumber').should('be.visible');
  });

  it('it can submit consumer-apply report', () => {
    enableEquifax();

    cy.clickByData('equifax-report-card-Equifax Apply');
    cy.getByName('reportsApplyOptions.accountTypeCode')
      .click()
      .then(() => {
        cy.contains('Buy Now Pay Later Facility').click();
      });
    cy.getByName('reportsApplyOptions.enquiryAmount').type('1500');
    cy.getByName('reportsApplyOptions.consentAndReport').eq(0).click();
    cy.getByName('reportsApplyOptions.consentAndReport').eq(1).click();

    personalDetails();
    currentAddress();

    cy.clickButton('Run Report').then(() => {
      cy.contains('Retrieving Equifax Apply Report for Matthew Hunt').should('exist');
    });
  });

  it('it can submit commercial-apply report', () => {
    enableEquifax();

    cy.clickByData('equifax-report-card-Equifax Commercial Apply');

    cy.getByName('reportsApplyOptions.accountTypeCode')
      .click()
      .then(() => {
        cy.contains('Bridging Finance').click();
      });
    cy.getByName('reportsApplyOptions.enquiryAmount').clear().type('1500');
    cy.getByName('reportsApplyOptions.consentAndReport').eq(0).click();

    personalDetails();
    currentAddress();

    cy.clickButton('Run Report').then(() => {
      cy.contains('Retrieving Equifax Commercial Apply Report for Matthew Hunt').should('exist');
    });
  });

  it('it can run ppsr search', () => {
    enableEquifax();

    cy.clickByData('equifax-report-card-PPSR Search');

    cy.getByName('collateralClass')
      .click()
      .then(() => {
        cy.contains('Other Goods').click();
      });
    cy.contains('Serial Number').should('exist');

    cy.getByName('collateralClass')
      .click()
      .then(() => {
        cy.contains('Watercraft').click();
      });
    cy.contains('Hull Identification Number').should('exist');

    cy.getByName('collateralClass')
      .click()
      .then(() => {
        cy.contains('Motor Vehicle').click();
      });
    cy.contains('Vehicle Identification Number').should('exist');
    cy.getByName('searchTerm').clear().type('20111020000061323');

    cy.clickButton('Run Report').then(() => {
      cy.contains('240610-A094E-197A9').should('exist');
      cy.contains('JDAG100S000732580').should('exist');
    });
  });

  it('it can run company file (current) search', () => {
    enableEquifax();

    cy.navigateTo('/equifax/company-file-current');

    cy.getByName('acn').clear().type('000425865');

    cy.clickButton('Run Report').then(() => {
      cy.contains('Company File Current').should('exist');
      cy.contains('Download PDF').should('exist');
    });
  });

  it('it shows the loading screen if the status is pending', () => {
    enableEquifax();

    cy.navigateTo('/equifax/company-file-current');
    cy.getByName('acn').clear().type('007249989');

    cy.clickButton('Run Report').then(() => {
      cy.contains('Running Company File Current Search Search for 007 249 989').should('exist');
    });
  });

  it('it shows the error screen if the status is failed', () => {
    enableEquifax();

    cy.navigateTo('/equifax/company-file-current');
    cy.getByName('acn').clear().type('004499987');

    cy.clickButton('Run Report').then(() => {
      cy.contains('Invalid Request').should('exist');
      cy.contains('400').should('exist');
    });
  });
});
