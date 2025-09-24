import { application, financialScorecardCalculator, incomes, person, roleTree } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesEmploymentJobStatus,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { format, sub } from 'date-fns';
import { HttpResponse, http } from 'msw';
import { EmploymentJobStatusOptions, PeopleFrequencyOptions, stateOptions } from '../../../../../constants';

describe('Income Step', () => {
  beforeEach(() => cy.navigateTo(`/v2/applications/${application.get.guid}/individual/income/${person.initial.id}`));

  it('can load the income step', () => {
    cy.contains('Income').should('exist');

    cy.contains('Total Employment').should('exist');
    cy.contains('0 months').should('exist');

    cy.contains('Total Monthly Income').should('exist');
    cy.contains('$0.00').should('exist');

    cy.contains('Current Income').should('exist');
  });

  it('can add a PAYG employment income', () => {
    cy.clickButton('Income');

    cy.contains('PAYG Employment').click();

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { months: 5 }), 'dd/MM/yyyy'));

    cy.getByName('individualIncome.onProbation').should('exist');

    cy.clickByData('primaryAction');
    cy.contains('On probation is required').should('exist');

    cy.radioByName('individualIncome.onProbation', ['No']);
    cy.contains('On probation is required').should('not.exist');

    cy.radioByName('individualIncome.onProbation', ['Yes']);
    cy.contains('On probation is required').should('not.exist');

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { years: 2 }), 'dd/MM/yyyy'));
    cy.getByName('individualIncome.onProbation').should('not.exist');

    cy.autocomplete('individualIncome.employmentStatus', EmploymentJobStatusOptions);
    cy.getByName('individualIncome.employmentStatus').should('have.value', EmploymentJobStatusOptions.at(-1)?.label);

    cy.getByName('individualIncome.jobTitle').clear().type('Pumpkin Farmer');
    cy.getByName('individualIncome.jobTitle').should('have.value', 'Pumpkin Farmer');

    cy.getByName('individualIncomeEmployerDetails.employerName').clear().type('Pumpkin Farm');
    cy.getByName('individualIncomeEmployerDetails.employerName').should('have.value', 'Pumpkin Farm');

    cy.getByName('individualIncomeEmployerDetails.abn').clear().type('12345678901');
    cy.getByName('individualIncomeEmployerDetails.abn').should('have.value', '12 345 678 901');

    cy.clickButton('Show Manual Address');

    cy.getByData('manual-address-form').should('exist');

    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').clear().type('1');
    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').should('have.value', '1');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').clear().type('Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').should('have.value', 'Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').clear().type('Farm');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').should('have.value', 'Farm');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').clear().type('Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').should('have.value', 'Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').clear().type('1234');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').should('have.value', '1234');

    cy.autocomplete('individualIncomeEmployerDetails.address.state', Object.values(stateOptions));
    cy.getByName('individualIncomeEmployerDetails.address.state').should('have.value', stateOptions.at(-1)?.label);

    cy.getByName('individualIncomeEmployerDetails.contactPerson.name').clear().type('Pumpkin Pete');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.name').should('have.value', 'Pumpkin Pete');

    cy.getByName('individualIncomeEmployerDetails.contactPerson.landline').clear().type('1234567890');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.landline').should('have.value', '12 3456 7890');

    cy.getByName('individualIncomeEmployerDetails.contactPerson.directMobile').clear().type('0987654321');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.directMobile').should('have.value', '09 8765 4321');

    cy.getByName('individualIncomeBaseSalary.netStandardPay').clear().type('100000');
    cy.getByName('individualIncomeBaseSalary.netStandardPay').should('have.value', '100,000');

    cy.autocomplete('individualIncomeBaseSalary.incomePeriod', PeopleFrequencyOptions);
    cy.getByName('individualIncomeBaseSalary.incomePeriod').should('have.value', PeopleFrequencyOptions.at(-1)?.label);

    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').clear().type('120000');
    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').should('have.value', '120,000');

    cy.getByName('individualIncomeAdditionalPackage.overtimePay').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.overtimePay').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.bonus').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.bonus').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.commission').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.commission').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.workAllowance').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.workAllowance').should('have.value', '100');

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json(incomes.get);
        }
      ),
    ]);

    cy.clickByData('primaryAction');

    cy.contains('Successfully income added').should('exist');

    cy.contains('h2', 'Income').should('exist');

    cy.contains('p', '2 years, 5 months').should('exist');
    cy.contains('p', '$100,400.00').should('exist');

    cy.getByData('current-income-table').within(() => {
      cy.get('tbody').children().should('have.length', 2);

      cy.contains('td', 'PAYG Employment').should('exist');
      cy.contains('td', 'Contract').should('exist');
      cy.contains('td', 'Pumpkin Farmer').should('exist');
      cy.contains('td', '22/06/2022').should('exist');
      cy.contains('td', '2 years, 5 months').should('exist');
      cy.contains('td', '$100,400.00').should('exist');

      cy.clickByData('expand-row');

      cy.contains('p', 'Income Situation').should('exist');
      cy.contains('p', 'Current').should('exist');
      cy.contains('p', 'Start Date').parent().contains('p', '22/06/2022').should('exist');
      cy.contains('p', 'Employment Status').parent().contains('p', 'Contract').should('exist');
      cy.contains('p', 'Job Title').parent().contains('p', 'Pumpkin Farmer').should('exist');
      cy.contains('p', 'Employer Name').parent().contains('p', 'Pumpkin Farm').should('exist');
      cy.contains('p', 'ABN').parent().contains('p', '12 345 678 901').should('exist');
      cy.contains('p', 'Address')
        .parent()
        .contains('p', '1 Pumpkin Farm, Pumpkinville, Western Australia, 1234')
        .should('exist');
      cy.contains('h6', 'Base Salary / Wage Details').should('exist');
      cy.contains('p', 'Net Standard Pay').parent().contains('p', '$100,400.00').should('exist');
      cy.contains('p', 'Income Period').parent().contains('p', 'Monthly').should('exist');
      cy.contains('p', 'Gross Annual Income').parent().contains('p', '$120,000.00').should('exist');
      cy.contains('h6', 'Additional Package Elements').should('exist');
      cy.contains('p', 'Overtime Pay').parent().contains('p', '$100.00').should('exist');
      cy.contains('p', 'Bonus').parent().contains('p', '$100.00').should('exist');
      cy.contains('p', 'Commission').parent().contains('p', '$100.00').should('exist');
      cy.contains('p', 'Work Allowance').parent().contains('p', '$100.00').should('exist');
      cy.contains('p', 'On Probation').parent().contains('p', '-').should('exist');
    });
  });

  it('can add income and reset form for new entry', () => {
    cy.clickButton('Income');

    cy.contains('PAYG Employment').click();

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { months: 5 }), 'dd/MM/yyyy'));

    cy.getByName('individualIncome.onProbation').should('exist');

    cy.clickByData('primaryAction');
    cy.contains('On probation is required').should('exist');

    cy.radioByName('individualIncome.onProbation', ['No']);
    cy.contains('On probation is required').should('not.exist');

    cy.radioByName('individualIncome.onProbation', ['Yes']);
    cy.contains('On probation is required').should('not.exist');

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { years: 2 }), 'dd/MM/yyyy'));
    cy.getByName('individualIncome.onProbation').should('not.exist');

    cy.autocomplete('individualIncome.employmentStatus', EmploymentJobStatusOptions);
    cy.getByName('individualIncome.employmentStatus').should('have.value', EmploymentJobStatusOptions.at(-1)?.label);

    cy.getByName('individualIncome.jobTitle').clear().type('Pumpkin Farmer');
    cy.getByName('individualIncome.jobTitle').should('have.value', 'Pumpkin Farmer');

    cy.getByName('individualIncomeEmployerDetails.employerName').clear().type('Pumpkin Farm');
    cy.getByName('individualIncomeEmployerDetails.employerName').should('have.value', 'Pumpkin Farm');

    cy.getByName('individualIncomeEmployerDetails.abn').clear().type('12345678901');
    cy.getByName('individualIncomeEmployerDetails.abn').should('have.value', '12 345 678 901');

    cy.clickButton('Show Manual Address');

    cy.getByData('manual-address-form').should('exist');

    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').clear().type('1');
    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').should('have.value', '1');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').clear().type('Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').should('have.value', 'Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').clear().type('Farm');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').should('have.value', 'Farm');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').clear().type('Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').should('have.value', 'Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').clear().type('1234');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').should('have.value', '1234');

    cy.autocomplete('individualIncomeEmployerDetails.address.state', Object.values(stateOptions));
    cy.getByName('individualIncomeEmployerDetails.address.state').should('have.value', stateOptions.at(-1)?.label);

    cy.getByName('individualIncomeEmployerDetails.contactPerson.name').clear().type('Pumpkin Pete');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.name').should('have.value', 'Pumpkin Pete');

    cy.getByName('individualIncomeEmployerDetails.contactPerson.landline').clear().type('1234567890');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.landline').should('have.value', '12 3456 7890');

    cy.getByName('individualIncomeEmployerDetails.contactPerson.directMobile').clear().type('0987654321');
    cy.getByName('individualIncomeEmployerDetails.contactPerson.directMobile').should('have.value', '09 8765 4321');

    cy.getByName('individualIncomeBaseSalary.netStandardPay').clear().type('100000');
    cy.getByName('individualIncomeBaseSalary.netStandardPay').should('have.value', '100,000');

    cy.autocomplete('individualIncomeBaseSalary.incomePeriod', PeopleFrequencyOptions);
    cy.getByName('individualIncomeBaseSalary.incomePeriod').should('have.value', PeopleFrequencyOptions.at(-1)?.label);

    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').clear().type('120000');
    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').should('have.value', '120,000');

    cy.getByName('individualIncomeAdditionalPackage.overtimePay').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.overtimePay').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.bonus').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.bonus').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.commission').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.commission').should('have.value', '100');

    cy.getByName('individualIncomeAdditionalPackage.workAllowance').clear().type('100');
    cy.getByName('individualIncomeAdditionalPackage.workAllowance').should('have.value', '100');

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json(incomes.get);
        }
      ),
    ]);

    cy.clickByData('quaternaryAction');

    cy.contains('Successfully income added').should('exist');
    cy.getByData('previous-income-table').should('not.exist');
    cy.contains('Add Income').should('exist');
  });

  it('can update income and reset form for new entry', () => {
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json(incomes.get);
        }
      ),
    ]);

    cy.contains('PAYG Employment').click();
    cy.getByName('individualIncomeBaseSalary.netStandardPay').clear().type('120000');
    cy.getByName('individualIncomeBaseSalary.netStandardPay').should('have.value', '120,000');

    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').clear().type('100000');
    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').should('have.value', '100,000');

    cy.clickByData('quaternaryAction');

    cy.contains('Successfully income updated').should('exist');
    cy.contains('Add Income').should('exist');
  });

  it('can add a previous PAYG employment income', () => {
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json(incomes.get);
        }
      ),
    ]);

    cy.clickButton('Employment');

    cy.contains('PAYG Employment').click();

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { months: 5 }), 'dd/MM/yyyy'));

    cy.getByName('individualIncome.onProbation').should('not.exist');

    cy.getByName('individualIncome.startDate')
      .clear()
      .type(format(sub(new Date(), { years: 5 }), 'dd/MM/yyyy'));

    cy.getByName('individualIncome.endDate').should('have.value', '21/06/2022');

    cy.autocomplete('individualIncome.employmentStatus', EmploymentJobStatusOptions);
    cy.getByName('individualIncome.employmentStatus').should('have.value', EmploymentJobStatusOptions.at(-1)?.label);

    cy.getByName('individualIncome.jobTitle').clear().type('Pumpkin Farmer');
    cy.getByName('individualIncome.jobTitle').should('have.value', 'Pumpkin Farmer');

    cy.getByName('individualIncomeEmployerDetails.employerName').clear().type('Pumpkin Farm');
    cy.getByName('individualIncomeEmployerDetails.employerName').should('have.value', 'Pumpkin Farm');

    cy.getByName('individualIncomeEmployerDetails.abn').clear().type('12345678901');
    cy.getByName('individualIncomeEmployerDetails.abn').should('have.value', '12 345 678 901');

    cy.clickButton('Show Manual Address');

    cy.getByData('manual-address-form').should('exist');

    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').clear().type('1');
    cy.getByName('individualIncomeEmployerDetails.address.streetNumber').should('have.value', '1');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').clear().type('Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetName').should('have.value', 'Pumpkin');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').clear().type('Farm');
    cy.getByName('individualIncomeEmployerDetails.address.streetType').should('have.value', 'Farm');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').clear().type('Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.suburb').should('have.value', 'Pumpkinville');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').clear().type('1234');
    cy.getByName('individualIncomeEmployerDetails.address.postcode').should('have.value', '1234');

    cy.autocomplete('individualIncomeEmployerDetails.address.state', Object.values(stateOptions));
    cy.getByName('individualIncomeEmployerDetails.address.state').should('have.value', stateOptions.at(-1)?.label);

    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json({
            ...incomes.get,
            previousIncomes: [{ ...incomes.incomes[1], endDate: '2022-06-21' }],
          });
        }
      ),
    ]);

    cy.clickByData('primaryAction');

    cy.contains('Successfully income added').should('exist');

    cy.getByData('previous-income-table').within(() => {
      cy.get('tbody').children().should('have.length', 2);

      cy.contains('td', 'PAYG Employment').should('exist');
      cy.contains('td', 'Contract').should('exist');
      cy.contains('td', 'Pumpkin Farmer').should('exist');
      cy.contains('td', '25/11/2019').should('exist');
      cy.contains('td', '21/06/2022').should('exist');
      cy.contains('td', '3 years').should('exist');

      cy.clickByData('expand-row');

      cy.contains('p', 'Income Situation').should('exist');
      cy.contains('p', 'Previous').should('exist');
      cy.contains('p', 'Start Date').parent().contains('p', '25/11/2019').should('exist');
      cy.contains('p', 'End Date').parent().contains('p', '21/06/2022').should('exist');
      cy.contains('p', 'Time').parent().contains('p', '3 years').should('exist');
      cy.contains('p', 'Employment Status').parent().contains('p', 'Contract').should('exist');
      cy.contains('p', 'Job Title').parent().contains('p', 'Pumpkin Farmer').should('exist');
      cy.contains('p', 'Employer Name').parent().contains('p', 'Pumpkin Farm').should('exist');
      cy.contains('p', 'ABN').parent().contains('p', '12 345 678 901').should('exist');
      cy.contains('p', 'Address')
        .parent()
        .contains('p', '1 Pumpkin Farm, Pumpkinville, Western Australia, 1234')
        .should('exist');
      cy.contains('h6', 'Base Salary / Wage Details').should('not.exist');
      cy.contains('p', 'Net Standard Pay').should('not.exist');
      cy.contains('p', 'Income Period').should('not.exist');
      cy.contains('p', 'Gross Annual Income').should('not.exist');
      cy.contains('h6', 'Additional Package Elements').should('not.exist');
      cy.contains('p', 'Overtime Pay').should('not.exist');
      cy.contains('p', 'Bonus').should('not.exist');
      cy.contains('p', 'Commission').should('not.exist');
      cy.contains('p', 'Work Allowance').should('not.exist');
      cy.contains('p', 'On Probation').should('not.exist');
    });
  });

  it('will not validate the on-probation field if the person is self-employed', () => {
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json({
            ...incomes.get,
            currentIncomes: [{ ...incomes.incomes[0], kind: { id: '12-29', name: 'Self-Employed' } }],
          });
        }
      ),
    ]);

    cy.clickButton('Income');

    cy.contains('Self Employed').click();

    cy.getByName('individualIncome.startDate').clear().type(format(new Date(), 'dd/MM/yyyy'));
    cy.autocomplete('individualIncome.employmentStatus', [
      NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther,
      NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany,
      NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader,
    ]);
    cy.getByName('individualIncome.employmentStatus').should('have.value', 'Self-Employed - Sole-Trader');

    cy.getByName('individualIncome.onProbation').should('not.exist');

    cy.clickByData('primaryAction');
    cy.contains('On probation is required').should('not.exist');

    cy.getByData('current-income-table').within(() => {
      cy.get('tbody').children().should('have.length', 2);

      cy.contains('td', 'Self-Employed').should('exist');
    });
  });

  it('can navigate back to type selector when adding income', () => {
    cy.clickButton('Income');

    cy.contains('PAYG Employment').click();

    cy.clickButton('Back');

    cy.contains('Add Income').should('exist');

    cy.clickButton('Back');

    cy.containsExact('Income').should('exist');
  });

  it('hide save and new button for commercial lending application', () => {
    const nodeId = roleTree.get.structures.at(0)?.children?.at(0)?.children.at(0)?.id;
    const entityId = roleTree.get.structures.at(0)?.children?.at(0)?.children.at(0)?.entity.id;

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
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/calculators/${financialScorecardCalculator.get.discoveryScorecard.id}`,
        () => {
          return HttpResponse.json(financialScorecardCalculator.get.discoveryScorecard);
        }
      ),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/${nodeId}`, () => {
        return HttpResponse.json(roleTree.get.structures.at(0)?.children?.at(0)?.children.at(0));
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/incomes/people/${entityId}`, () => {
        return HttpResponse.json(incomes.get);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/incomes/people/${incomes.get.id}`, () => {
        return HttpResponse.json(incomes.get);
      }),
    ]);

    cy.navigateTo(
      `/v2/applications/${application.get.guid}/commercial/discovery/role-tree/${roleTree.get.structures.at(0)?.id}/${nodeId}/income/${incomes.get.id}`
    );

    cy.wait(500);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Income');
    cy.contains('PAYG Employment').click();
    cy.contains('Save & New').should('not.exist');

    cy.clickButton('Cancel');
    cy.contains('td', 'PAYG Employment').click();
    cy.contains('Edit PAYG Employment').should('exist');
    cy.contains('Save & New').should('not.exist');
  });

  it('renders income summary table with and without records', () => {
    cy.clickButton('Income');

    cy.contains('No Income').click();

    cy.contains('Income Summary').should('exist');

    cy.contains('No income records found').should('exist');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/incomes/people/${incomes.get.id}`, () => {
        return HttpResponse.json(incomes.get);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.clickButton('Employment');

    cy.contains('Child Support').click();

    cy.contains('Income Summary').should('exist');

    cy.contains('PAYG Employment').should('exist');
  });

  it('can update a primary income and to a previous income and hides the appropriate fields', () => {
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json(incomes.get);
        }
      ),
    ]);

    cy.contains('PAYG Employment').click();

    cy.clickByName('situation');
    cy.contains('Previous Employment').click();

    cy.contains('Edit PAYG Employment').should('exist');

    cy.getByName('individualIncomeBaseSalary.netStandardPay').should('not.exist');
    cy.getByName('individualIncomeBaseSalary.grossAnnualIncome').should('not.exist');
    cy.contains('Contact Person').should('not.exist');
    cy.contains('Base Salary / Wage Details').should('not.exist');
    cy.contains('Additional Package Elements').should('not.exist');

    cy.clickByData('quaternaryAction');

    cy.contains('Successfully income updated').should('exist');
    cy.contains('Add Income').should('exist');
  });

  it('will show rental income on the page when not a previous rental income', () => {
    cy.worker([
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`,
        () => {
          return HttpResponse.json(incomes.get);
        }
      ),
    ]);

    cy.clickButton('Income');

    cy.contains('Investment Income').click();
    cy.contains('Rental Income').click();

    cy.contains('Details').should('exist');
    cy.contains('Income Amount').should('exist').type('1000');
    cy.contains('Income Period').should('exist').type('Monthly');

    cy.clickByName('situation');
    cy.contains('Secondary Income').click();

    cy.contains('Details').should('exist');
    cy.contains('Income Amount').should('exist');
    cy.contains('Income Period').should('exist');

    cy.clickByName('situation');
    cy.contains('Previous Employment').click();

    cy.contains('Details').should('not.exist');
    cy.contains('Income Amount').should('not.exist');
    cy.contains('Income Period').should('not.exist');
  });
});
