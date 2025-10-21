import { application, currentUser, submissionAcknowledgements } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('API Submissions', () => {
  it('shows api submissions page page', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            features: {
              ...currentUser.initial.user.features,
              newSubmitViaApi: true,
            },
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          hasLenderSubmissions: true,
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('API Submissions').should('exist');
    cy.navigateTo(`/v2/applications/${application.get.guid}/api-submissions`);
    cy.contains('Plenti').should('exist');
    cy.contains('MoneyPlace').should('exist');
  });

  it('does not show api submissions page', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            features: {
              ...currentUser.initial.user.features,
              newSubmitViaApi: false,
            },
          },
        });
      }),
    ]);
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('API Submissions').should('not.exist');
  });

  it('opens drawer for success and failed submissions', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            features: {
              ...currentUser.initial.user.features,
              newSubmitViaApi: true,
            },
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          hasLenderSubmissions: true,
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('API Submissions').should('exist');
    cy.navigateTo(`/v2/applications/${application.get.guid}/api-submissions`);
    cy.contains('Success').click();
    cy.contains('Submission Details').should('exist');
    cy.clickButton('Close');
    cy.contains('Failed').click();
    cy.contains('Submission Details').should('exist');
    cy.clickButton('Close');
    cy.contains('Processing').click();
    cy.getByName('Submission Details').should('not.exist');
  });

  it('hides submit via api button', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            features: {
              ...currentUser.initial.user.features,
              newSubmitViaApi: false,
            },
          },
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Submit via API').should('not.exist');
  });

  it('shows submit via api button', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            features: {
              ...currentUser.initial.user.features,
              newSubmitViaApi: true,
            },
          },
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Submit via API').should('exist');
    cy.contains('Submit via API').should('not.be.disabled');
  });

  it('shows submission warning messages', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            features: {
              ...currentUser.initial.user.features,
              newSubmitViaApi: true,
            },
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/submission-acknowledgements`, () => {
        return HttpResponse.json(submissionAcknowledgements.get.error, { status: 422 });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Submit via API').should('exist');
    cy.clickButton('Submit via API');
    cy.contains('Submit to Lender via API').should('exist');
    cy.contains('No active credentials for the selected lender.').should('exist');
  });

  it('shows submission acknowledgements', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            features: {
              ...currentUser.initial.user.features,
              newSubmitViaApi: true,
            },
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/submission-acknowledgements`, () => {
        return HttpResponse.json(submissionAcknowledgements.get.success);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Submit via API').should('exist');
    cy.clickButton('Submit via API');
    cy.contains('Submission Acknowledgements').should('exist');
    cy.contains('CPD documents have been signed by the applicants and filed against the application.').should('exist');
    cy.contains(
      'Privacy disclosure and credit guide and quote has been signed and filed against the application.'
    ).should('exist');
  });

  it('shows lender submission flow', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            features: {
              ...currentUser.initial.user.features,
              newSubmitViaApi: true,
            },
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/submission-acknowledgements`, () => {
        return HttpResponse.json(submissionAcknowledgements.get.success);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.clickButton('Submit via API');
    cy.contains('Submission Acknowledgements').should('exist');
    cy.contains('CPD documents have been signed by the applicants and filed against the application.').click();
    cy.contains(
      'Privacy disclosure and credit guide and quote has been signed and filed against the application.'
    ).click();
    cy.contains('Submit Application').should('not.be.disabled');
    cy.clickButton('Submit Application');

    cy.window().then((win) => {
      win.postMessage(
        {
          type: 'FLEXAPP_LENDER_SUBMIT',
          id: '1234567890',
          payload: {
            message: 'Acknowledgement received',
            applicationId: application.get.guid,
          },
        },
        '*'
      );
    });

    cy.contains('Application successfully submitted.').should('exist');
  });
});
