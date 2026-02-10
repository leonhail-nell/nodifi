import { applicationLoader, applicationQuoteLoader, entitiesLoader, summaryLoader } from '@nodifi/loaders';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ApplicationNavigationProvider, BrokerHubProvider } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { LoaderFunctionArgs, RouteObject } from 'react-router';
import { businessRoutes } from './business.routes';
import { commercialRoutes } from './commercial.routes';
import { directIntegrationsRoutes } from './directIntegrations.routes';
import { individualRoutes } from './individual.routes';

export const applicationsRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    handle: { context: paths.applications.path, showApplicationBar: true, showTabs: true },
    path: `v2/applications/:application`,
    children: [
      {
        index: true,
        loader: async ({ params: { application } }) => await applicationLoader({ queryClient, application }),
      },
      {
        handle: { showApplicationBar: false },
        element: <ApplicationNavigationProvider />,
        children: [
          ...commercialRoutes({ queryClient }),
          ...individualRoutes({ queryClient }),
          ...businessRoutes({ queryClient }),
        ],
      },
      {
        lazy: async () => await import('@nodifi/pages/DetailsLayout.page').then(convertModule()),
        children: [
          {
            path: paths.applications.application.summary.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Summary/SummaryLayout.page').then(convertModule()),
            children: [
              {
                index: true,
                loader: async ({ params: { application } }: LoaderFunctionArgs) =>
                  await summaryLoader({ queryClient, application }),
              },
              {
                path: paths.applications.application.summary.enquiry.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Summary/EnquirySummary.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.summary.opportunity.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Summary/OpportunitySummary.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.summary.deal.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Summary/DealSummary.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.applications.application.loanDetails.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/LoanDetails.page').then(convertModule()),
          },
          {
            path: paths.applications.application.purchases.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/SecuritiesIndex.page').then(convertModule()),
          },
          {
            path: paths.applications.application.servicing.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Servicing.page').then(convertModule()),
          },
          {
            path: paths.applications.application.applicationDetails.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/ApplicationDetails.page').then(convertModule()),
          },
          {
            path: paths.applications.application.documents.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Documents.page').then(convertModule()),
              },
              {
                path: paths.applications.application.documents.generate.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/GenerateDocuments/GenerateDocument.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.documents.generate.taxInvoiceRequest.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/GenerateDocuments/TaxInvoiceRequest.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.documents.generate.brokerageOriginationFeeInvoice.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/GenerateDocuments/BrokerageAndOriginationFeeInvoice.page').then(
                        convertModule()
                      ),
                  },
                ],
              },
            ],
          },
          {
            path: paths.applications.application.quotes.path,
            lazy: async () => await import('@nodifi/pages/Applications/Application/Quotes.page').then(convertModule()),
          },
          {
            path: paths.applications.application.amortisation.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Amortisation.page').then(convertModule()),
          },
          {
            path: paths.applications.application.apiSubmissions.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/ApiSubmissions.page').then(convertModule()),
          },
          {
            path: paths.applications.application.entities.path,
            loader: async ({ params: { application, structure } }: LoaderFunctionArgs) =>
              await entitiesLoader({ queryClient, application, structure }),
            children: [
              {
                path: paths.applications.application.entities.structure.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Entities/EntitiesLayout.page').then(
                    convertModule()
                  ),
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Entities/Entities.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.entities.structure.node.path,
                    children: [
                      {
                        index: true,
                        path: paths.applications.application.entities.structure.node.details.path,
                        lazy: async () =>
                          await import('@nodifi/pages/Applications/Application/Entities/NodeDetails.page').then(
                            convertModule()
                          ),
                      },
                    ],
                  },
                ],
              },
            ],
          },
          {
            path: paths.applications.application.feasibility.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Feasibility.page').then(convertModule()),
          },
          {
            path: paths.applications.application.creditPapers.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/CreditPapers.page').then(convertModule()),
          },
          {
            path: paths.applications.application.primaryScenarioDetails.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/PrimaryScenarioDetails.page').then(convertModule()),
          },
          {
            path: paths.applications.application.quotes.path,
            element: <BrokerHubProvider />,
            children: [
              {
                path: paths.applications.application.quotes.new.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/NewApplicationQuote.page').then(convertModule()),
              },
              {
                path: paths.applications.application.quotes.quote.path,
                children: [
                  {
                    index: true,
                    loader: async ({ params: { application, quote } }: LoaderFunctionArgs) =>
                      await applicationQuoteLoader({ queryClient, application, quote }),
                  },
                  {
                    path: paths.applications.application.quotes.quote.lenderComparison.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/EditLenderComparison.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.quotes.quote.loanCalculator.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/EditLoanCalculator.page').then(
                        convertModule()
                      ),
                  },
                ],
              },
            ],
          },
          {
            path: paths.applications.application.purchases.path,
            children: [
              {
                path: paths.applications.application.purchases.create.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Purchases/AddSecurity.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.purchases.security.path,
                lazy: async () =>
                  await import('@nodifi/pages/Applications/Application/Purchases/EditSecurity.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.purchases.policy.path,
                children: [
                  {
                    path: paths.applications.application.purchases.policy.create.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Purchases/AddPolicy.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.purchases.policy.policy.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Applications/Application/Purchases/EditPolicy.page').then(
                        convertModule()
                      ),
                  },
                ],
              },
            ],
          },
          {
            path: paths.applications.application.clientPortalConfiguration.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/ClientPortalConfiguration.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.notes.path,
            lazy: async () => await import('@nodifi/pages/Applications/Application/Notes.page').then(convertModule()),
          },
          {
            path: paths.applications.application.data.path,
            lazy: async () => await import('@nodifi/pages/Applications/Application/Data.page').then(convertModule()),
          },
        ],
      },
      {
        path: paths.applications.application.loanCalculator.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/AmortisationCalculator.page').then(convertModule()),
      },
      {
        path: paths.applications.application.cpdd.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/GenerateDocuments/EditCpdDocument.page').then(
            convertModule()
          ),
      },
      {
        path: paths.applications.application.bid.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/GenerateDocuments/EditBidDocument.page').then(
            convertModule()
          ),
      },
      {
        path: paths.applications.application.submitToLender.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/SubmitToLender.page').then(convertModule()),
      },
      {
        path: paths.applications.application.submissionAcknowledgements.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/SubmissionAcknowledgements.page').then(convertModule()),
      },
      {
        path: paths.applications.application.submitViaApi.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/SubmitViaApi.page').then(convertModule()),
          },

          {
            path: paths.applications.application.submitViaApi.submission.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/SubmitViaApiResult.page').then(convertModule()),
          },
        ],
      },
      {
        path: paths.applications.application.smsWidget.path,
        lazy: async () => await import('@nodifi/pages/Applications/Application/SmsWidget.page').then(convertModule()),
      },
      ...directIntegrationsRoutes({ queryClient }),
    ],
  },
];
