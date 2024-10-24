import { BaseProvider } from '@/providers/BaseProvider';
import { applicationRoutes } from '@/routes';
import { NodifiEnumValuesApplicationType } from '@/types/enums';
import { ApplicationDataFactory, CommercialEntityDataFactory } from '@/utils/Factories';
import { CommercialLenderDataFactory } from '@/utils/Factories/data/applicationForms/Enquiry/commercialLenderDataFactory';
import { EnquiryDataFactory } from '@/utils/Factories/data/applicationForms/Enquiry/enquiryDataFactory';
import { orderBy } from 'lodash';
import { HttpResponse, http } from 'msw';
import { RouterProvider, createMemoryRouter } from 'react-router-dom';

describe('Enquiry', () => {
  const application = ApplicationDataFactory.create({
    applicationType: NodifiEnumValuesApplicationType.CommercialLending,
  });
  const enquiry = EnquiryDataFactory.withKeyContacts(8).create();
  const lenders = CommercialLenderDataFactory.createMany(8);
  const entities = CommercialEntityDataFactory.createMany(6);

  before(() => {
    cy.mockEndpoint([
      http.get(`http://localhost/applications/${application.guid}`, () => {
        return HttpResponse.json(application);
      }),
      http.get(`http://localhost/applications/${application.guid}/forms/enquiry`, () => {
        return HttpResponse.json(enquiry);
      }),
      http.get('http://localhost/commercial-lenders', () => {
        return HttpResponse.json(lenders);
      }),
      http.get(`http://localhost/applications/${application.guid}/forms/enquiry/commercial-entities`, () => {
        return HttpResponse.json(entities);
      }),
    ]);
  });

  beforeEach(() => {
    const router = createMemoryRouter(applicationRoutes(), {
      initialEntries: [`/v2/applications/${application.guid}/commercial-lending/enquiry`],
    });

    cy.mount(
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  });

  it('renders with a list of key contacts ordered by name', () => {
    cy.get('[data-testid="key-contacts-table"]').should('exist').find('tbody').find('tr').should('have.length', 8);

    const nameAsc = orderBy(enquiry.keyContacts, 'personalDetails.fullName', 'asc');
    cy.get('[data-testid="key-contacts-table"]')
      .find('tbody')
      .find('tr>td')
      .then((element) => Cypress._.map(element, 'innerText'))
      .should((rows) => {
        const offset = 5;
        nameAsc.every((data, index) => {
          index = index === 0 ? 1 : index + offset;
          expect(data.personalDetails.fullName).eq(rows[index]);
        });
      });
  });

  it('allows the user to sort by role name', () => {
    cy.get('[data-testid="key-contacts-table"]').should('exist').find('tbody').find('tr').should('have.length', 8);

    const roleAsc = orderBy(enquiry.keyContacts, 'commercialRole', 'asc');
    cy.get('[data-testid="key-contacts-table"]')
      .find('tbody')
      .find('tr>td')
      .then((element) => Cypress._.map(element, 'innerText'))
      .should((rows) => {
        const roleColumn = roleAsc.map((value) => value.commercialRole);
        expect(rows.filter((_value, index) => index === 0 || index % 5 === 0)).not.to.deep.eq(roleColumn);
      });

    cy.get('[data-testid="key-contacts-table"]').contains('Role').click();

    cy.get('[data-testid="key-contacts-table"]')
      .find('tbody')
      .find('tr>td')
      .then((element) => Cypress._.map(element, 'innerText'))
      .should((rows) => {
        const roleColumn = roleAsc.map((value) => value.commercialRole);
        expect(rows.filter((_value, index) => index === 0 || index % 5 === 0)).to.deep.eq(roleColumn);
      });
  });

  describe('Key Contact Table Actions', () => {
    const name = 'Random Name';

    before(() => {
      cy.mockEndpoint([
        http.get(`http://localhost/applications/${application.guid}/forms/enquiry`, () => {
          return HttpResponse.json(EnquiryDataFactory.withSingleKeyContact(name).create());
        }),
        http.get('http://localhost/commercial-lenders', () => {
          return HttpResponse.json([]);
        }),
      ]);
    });

    it('can open the key contacts actions for an existing row', () => {
      cy.get('[data-testid="key-contacts-table"]').as('keyContactsTable').should('exist');
      cy.get('@keyContactsTable').find('tbody tr>td').should('have.length', 5).last().click();

      cy.contains('Edit');
      cy.contains('Delete');
    });

    it('can open the key contacts delete modal', () => {
      cy.get('[data-testid="key-contacts-table"]').as('keyContactsTable').should('exist');
      cy.get('@keyContactsTable').find('tbody tr>td').should('have.length', 5).last().click();

      cy.contains('Delete').click();

      cy.contains('Delete Key Contact');
      cy.contains(`Are you sure you want to delete the key contact ${name}?`);
    });
  });

  it('shows the button to add a primary borrower if not provided which can be navigated too', () => {
    cy.get('[data-testid="page-borrower-button-change"]').should('not.exist');
    cy.get('[data-testid="page-borrower-button-set"]').should('exist').click();

    cy.contains('Add Primary Entity');
  });

  describe('With Primary Entity Selected', () => {
    before(() => {
      cy.mockEndpoint([
        http.get(`http://localhost/applications/${application.guid}/forms/enquiry`, () => {
          return HttpResponse.json(EnquiryDataFactory.withPrimaryBorrower().create());
        }),
        http.get(`http://localhost/applications/${application.guid}/forms/enquiry/commercial-entities`, () => {
          return HttpResponse.json(CommercialEntityDataFactory.createMany(6));
        }),
        http.get(`http://localhost/applications/${application.guid}/forms/enquiry/business/*`, () => {
          return HttpResponse.json(CommercialEntityDataFactory.create());
        }),
      ]);
    });

    it('shows the button change primary borrower option if has existing state', () => {
      cy.get('[data-testid="page-borrower-button-set"]').should('not.exist');

      cy.get('[data-testid="page-borrower-button-change"]').should('exist').contains('Change');
    });

    it('shows the side bar once the change option has been selected which can also be closed', () => {
      cy.get('[data-testid="page-borrower-button-change"]').should('exist').contains('Change').click();

      cy.get('[data-testid="entity-search-drawer"]').should('exist').contains('Select Existing Entity');
      cy.get('[data-testid="entity-search-drawer"]').find('button').contains('Cancel').click();

      cy.get('[data-testid="entity-search-drawer"]').should('not.exist');
    });

    it('can navigate to the edit borrower view', () => {
      cy.get('[data-testid="page-borrower-button-edit"]').should('exist').click();

      cy.contains('Edit Primary Entity');
    });
  });

  it('prevents the user entering non-digit values into employee count', () => {
    cy.get('[data-testid="questionnaire-number-of-employees"]')
      .should('exist')
      .type('bannanan^~54asdasd3$%.21')
      .find('input')
      .should('have.value', '54,321');
  });

  it('shows the lenders and banking tooltips when hovered', () => {
    cy.get('[data-testid="lenders-primary-bank"]')
      .should('exist')
      .find('svg.MuiSvgIcon-colorInfo')
      .trigger('mouseover');

    cy.clock()
      .tick(1000)
      .get('div.MuiTooltip-tooltip')
      .contains('Nominate the lender(s) where the client has their main business trading accounts and facilities.');
  });

  it('allows the user to select an existing banker', () => {
    cy.get('[data-testid="lenders-primary-bank"]').should('exist').find('input').should('have.value', '').click();

    cy.get('ul#primaryBank-listbox').find('div.MuiListItemButton-root').first().click();

    cy.get('[data-testid="lenders-primary-bank"]').find('input').should('not.have.value', '');
  });

  it('allows the user to add a new banker', () => {
    const newBank = 'My cool new bank';
    cy.get('[data-testid="lenders-primary-bank"]').should('exist').find('input').should('have.value', '').type(newBank);

    cy.get('[data-testid="lenders-primary-bank"]').find('input').should('have.value', newBank);
  });

  it('allows the user to add multiple lender options', () => {
    for (let i = 0; i < 3; i++) {
      cy.get('[data-testid="lenders-other-lenders-multi"]')
        .should('exist')
        .find('input')
        .should('have.value', '')
        .click();

      cy.get('ul#otherLenders-listbox').find('div.MuiListItemButton-root').first().click();
    }

    cy.get('[data-testid="lenders-other-lenders-multi"]').find('div.MuiChip-root').should('have.length', 3);
  });

  it('allows the user to add multiple lender options and add multiple extra ones not in list', () => {
    for (let i = 0; i < 3; i++) {
      cy.get('[data-testid="lenders-other-lenders-multi"]').should('exist').find('input').click();

      cy.get('ul#otherLenders-listbox').find('div.MuiListItemButton-root').first().click();

      const newLender = `My cool new Lender ${i}`;
      cy.get('[data-testid="lenders-other-lenders-multi"]').find('input').type(newLender);
      cy.get('ul#otherLenders-listbox').find('div.MuiListItemButton-root').first().click();
    }
    cy.get('[data-testid="lenders-other-lenders-multi"]').find('div.MuiChip-root').should('have.length', 6);
  });
});
