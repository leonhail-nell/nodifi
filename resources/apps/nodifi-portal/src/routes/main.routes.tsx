import { DocumentCollectionErrorBoundary } from '@/components/DocumentCollectionErrorBoundary.component';
import { AuthenticationLayout } from '@/components/Layout/AuthenticationLayout.component';
import { ClientExperienceLayout } from '@/components/Layout/ClientExperienceLayout.component';
import { DefaultLayout } from '@/components/Layout/DefaultLayout.component';
import { createBrowserRouter } from '@datadog/browser-rum-react/react-router-v6';
import { ProtectedRoute } from '@nodifi/auth';
import { clientApi } from '@nodifi/client-api';
import {
  ApplicationErrorBoundary,
  BankStatementErrorBoundary,
  BrokerHubProvider,
  businessApplicationRoutes,
  commercialLendingRoutes,
  individualApplicationRoutes,
  NavigationProvider,
  PageLoader,
  QueryKeys,
  ReferralHubAgreementCreateErrorBoundary,
} from '@nodifi/ui';
import {
  ApplicationLoader,
  ApplicationQuoteLoader,
  EntitiesLoader,
  IndividualNodeLoader,
  SubmissionAcknowledgementsLoader,
} from '@nodifi/ui/src/routes/loaders';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { HttpStatusCode } from 'axios';
import { Navigate, redirect, RouteObject, RouterProvider } from 'react-router-dom';
import { authenticationRoutes } from './authentication.routes';
import { paths } from './paths';

export const mainRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.home.path,
    element: <Navigate to={paths.applications.path} />,
  },
  {
    element: <AuthenticationLayout />,
    children: [...authenticationRoutes()],
  },
  {
    path: paths.documentCollection.path,
    children: [
      {
        index: true,
        loader: () => {
          throw new Response('Not Found', {
            status: HttpStatusCode.NotFound,
          });
        },
        errorElement: <DocumentCollectionErrorBoundary />,
      },
      {
        path: paths.documentCollection.request.path,
        element: <ClientExperienceLayout />,
        errorElement: <DocumentCollectionErrorBoundary />,
        loader: async ({ params }) =>
          queryClient.fetchQuery({
            queryKey: QueryKeys.documentCollection.details(params.hashId),
            queryFn: () => clientApi.get(`document-collection/${params.hashId}/details`),
          }),
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@/pages/DocumentCollection/ViewDocumentCollectionRequest.page').then(convertModule()),
          },
        ],
      },
    ],
  },
  {
    path: paths.bankStatements.path,
    children: [
      {
        path: paths.bankStatements.request.path,
        element: <ClientExperienceLayout />,
        errorElement: <BankStatementErrorBoundary />,
        loader: async ({ params }) =>
          queryClient.fetchQuery({
            queryKey: QueryKeys.bankStatements.details(params.hashId),
            queryFn: () => clientApi.get(`bank-statements/${params.hashId}/details`),
          }),
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@/pages/BankStatementRequests/ViewBankStatementRequest.page').then(convertModule()),
          },
        ],
      },
    ],
  },
  {
    element: (
      <ProtectedRoute
        onLoading={<PageLoader isLoading />}
        onUnAuthenticated={<Navigate to={paths.login.href()} />}
        onAuthenticated={<DefaultLayout />}
      />
    ),

    children: [
      {
        index: true,
        loader: async () => {
          queryClient.invalidateQueries({
            predicate: (query) => query.queryKey === QueryKeys.accountSettings.group.theme,
          });
          return redirect(paths.applications.href());
        },
      },
      {
        errorElement: <ApplicationErrorBoundary />,
        children: [
          {
            path: paths.equifax.path,
            loader: async () => redirect(paths.tools.equifax.href()),
          },
          {
            path: paths.accountSettings.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/AccountSettings.page').then(convertModule()),
              },
              {
                path: paths.accountSettings.twoFactorSetup.path,
                lazy: async () => await import('@/pages/AccountSettings/TwoFactorSetup.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.applications.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/Applications.page').then(convertModule()),
              },
              {
                path: paths.applications.create.path,
                lazy: async () => await import('@/pages/Applications/Application/Create.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.afxReferrals.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/AfxReferrals.page').then(convertModule()),
              },
              {
                path: paths.afxReferrals.referrals.referral.path,
                lazy: async () =>
                  await import('@/pages/AfxReferrals/Referrals/ViewReferral.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.newReferral.path,
            children: [
              {
                index: true,
                loader: async () => {
                  const userData = await queryClient.fetchQuery<{
                    user: App.Data.UserData;
                    tenant: App.Data.TenantData;
                  }>({
                    queryKey: QueryKeys.users.current,
                    queryFn: () => clientApi.get('users/current-user'),
                  });

                  if (userData && userData.user?.defaultGroup?.isHubOwner) {
                    return redirect(paths.newReferral.create.href());
                  } else {
                    return redirect(paths.newReferral.wizard.href());
                  }
                },
              },
              {
                path: paths.newReferral.create.path,
                lazy: async () => await import('@/pages/NewReferral.page').then(convertModule()),
              },
              {
                path: paths.newReferral.wizard.path,
                lazy: async () => await import('@/pages/NewReferralWizard.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.brokerHub.path,
            element: <BrokerHubProvider />,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/BrokerHub/BrokerHub.page').then(convertModule()),
              },
              {
                path: paths.brokerHub.lmgAssetFinanceKnowledge.path,
                lazy: async () => await import('@/pages/BrokerHub/AssetFinanceKnowledge.page').then(convertModule()),
              },
              {
                path: paths.brokerHub.lmgCommercialFinanceKnowledge.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import(
                        '@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceKnowledge.page'
                      ).then(convertModule()),
                  },
                  {
                    path: paths.brokerHub.lmgCommercialFinanceKnowledge.lmgAssetFinanceKnowledgeIndustry.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import(
                            '@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceIndustryKnowledge.page'
                          ).then(convertModule()),
                      },
                      {
                        path: paths.brokerHub.lmgCommercialFinanceKnowledge.lmgAssetFinanceKnowledgeIndustry.industry
                          .path,
                        lazy: async () =>
                          await import(
                            '@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceIndustryKnowledge.page'
                          ).then(convertModule()),
                      },
                    ],
                  },
                ],
              },
              {
                path: paths.brokerHub.lenderResources.path,
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@/pages/BrokerHub/LenderResources.page').then(convertModule()),
                  },
                  {
                    path: paths.brokerHub.lenderResources.lender.path,
                    lazy: async () =>
                      await import('@/pages/BrokerHub/LenderResourcesSingle.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.brokerHub.brokerResources.path,
                lazy: async () => await import('@/pages/BrokerHub/BrokerResources.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.systemManagement.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/SystemManagementTools.page').then(convertModule()),
              },
              {
                path: paths.systemManagement.integrations.path,
                lazy: async () =>
                  await import('@/pages/SystemManagement/IntegrationSettings.page').then(convertModule()),
              },
              {
                path: paths.systemManagement.groupSettings.path,
                lazy: async () => await import('@/pages/SystemManagement/GroupSettings.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.insights.chat.href(),
            lazy: async () => await import('@/insights/pages/Insights.page').then(convertModule()),
          },
          {
            path: paths.reportIncident.path,
            lazy: async () =>
              await import('@/pages/SystemManagement/SecurityIncidentReport.page').then(convertModule()),
          },
          {
            path: paths.tools.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/MyCRMTools.page').then(convertModule()),
              },
              {
                path: paths.tools.glassGuide.path,
                lazy: async () => await import('@/pages/Tools/GlassGuide.page').then(convertModule()),
              },
              {
                path: paths.tools.abnLookup.path,
                lazy: async () => await import('@/pages/Tools/AbnLookup.page').then(convertModule()),
              },
              {
                path: paths.tools.servicingCalculator.path,
                lazy: async () => await import('@/pages/Tools/ServiceabilityCalculator.page').then(convertModule()),
              },
              {
                path: paths.tools.ytdPayCalculator.path,
                lazy: async () => await import('@/pages/Tools/YTDPayCalculator.page').then(convertModule()),
              },
              {
                path: paths.tools.propertyDevelopmentFundingWorksheet.path,
                lazy: async () =>
                  await import('@/pages/Tools/PropertyDevelopmentFundingWorksheet.page').then(convertModule()),
              },
              {
                path: paths.tools.weightedAverageLeaseExpiry.path,
                lazy: async () => await import('@/pages/Tools/WeightedAverageLeaseExpiry.page').then(convertModule()),
              },
              {
                path: paths.tools.statementOfPosition.path,
                lazy: async () => await import('@/pages/Tools/StatementOfPosition.page').then(convertModule()),
              },
              {
                path: paths.tools.basCalculator.path,
                lazy: async () => await import('@/pages/Tools/BASCalculator.page').then(convertModule()),
              },
              {
                path: paths.tools.equifax.path,
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@/pages/Tools/Equifax/Equifax.page').then(convertModule()),
                  },
                  {
                    path: paths.tools.equifax.scoreSeeker.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import('@/pages/Tools/Equifax/EquifaxNewScoreSeeker.page').then(convertModule()),
                      },
                      {
                        path: paths.tools.equifax.scoreSeeker.report.path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxScoreSeekerReport.page').then(convertModule()),
                          },
                          {
                            path: paths.tools.equifax.scoreSeeker.edit.path,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxNewScoreSeeker.page').then(convertModule()),
                          },
                        ],
                      },
                    ],
                  },
                  {
                    path: paths.tools.equifax.apply.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import('@/pages/Tools/Equifax/EquifaxNewApplyReport.page').then(convertModule()),
                      },
                      {
                        path: paths.tools.equifax.apply.report.path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxApplyReport.page').then(convertModule()),
                          },
                          {
                            path: paths.tools.equifax.apply.edit.path,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxNewApplyReport.page').then(convertModule()),
                          },
                        ],
                      },
                    ],
                  },
                  {
                    path: paths.tools.equifax.commercialApply.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import('@/pages/Tools/Equifax/EquifaxNewCommercialApplyReport.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.tools.equifax.commercialApply.report.path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxCommercialApplyReport.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.tools.equifax.commercialApply.edit.path,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxNewCommercialApplyReport.page').then(
                                convertModule()
                              ),
                          },
                        ],
                      },
                    ],
                  },
                  {
                    path: paths.tools.equifax.ppsr.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import('@/pages/Tools/Equifax/EquifaxNewPPSRReport.page').then(convertModule()),
                      },
                      {
                        path: paths.tools.equifax.ppsr.report.path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxPPSRDetails.page').then(convertModule()),
                          },
                          {
                            path: paths.tools.equifax.ppsr.edit.path,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxNewPPSRReport.page').then(convertModule()),
                          },
                        ],
                      },
                    ],
                  },
                  {
                    path: paths.tools.equifax.beneficialOwner.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import('@/pages/Tools/Equifax/EquifaxCompanyBeneficialOwnership.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.tools.equifax.beneficialOwner.report.path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxCompanyBeneficialOwnershipReport.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.tools.equifax.beneficialOwner.edit.path,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxCompanyBeneficialOwnership.page').then(
                                convertModule()
                              ),
                          },
                        ],
                      },
                    ],
                  },
                  {
                    path: paths.tools.equifax.companyFileCurrent.path,
                    children: [
                      {
                        index: true,
                        lazy: async () =>
                          await import('@/pages/Tools/Equifax/EquifaxCompanyFileCurrent.page').then(convertModule()),
                      },
                      {
                        path: paths.tools.equifax.companyFileCurrent.report.path,
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxCompanyFileCurrentReport.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.tools.equifax.companyFileCurrent.edit.path,
                            lazy: async () =>
                              await import('@/pages/Tools/Equifax/EquifaxCompanyFileCurrent.page').then(
                                convertModule()
                              ),
                          },
                        ],
                      },
                    ],
                  },
                ],
              },
            ],
          },
          {
            path: paths.quotes.path,
            element: <BrokerHubProvider />,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/Quotes/QuotesIndex.page').then(convertModule()),
              },
              {
                path: paths.quotes.create.path,
                lazy: async () => await import('@/pages/Quotes/CreateQuote.page').then(convertModule()),
              },
              {
                path: paths.quotes.addQuote.path,
                lazy: async () => await import('@/pages/Quotes/AddQuote.page').then(convertModule()),
              },
              {
                path: paths.quotes.wizard.path,
                lazy: async () => await import('@/pages/Quotes/QuoteWizard.page').then(convertModule()),
              },
              {
                path: paths.quotes.createTemplate.path,
                lazy: async () => await import('@/pages/Quotes/EditQuoteTemplate.page').then(convertModule()),
              },
              {
                path: paths.quotes.loanCalculators.path,
                lazy: async () => await import('@/pages/Quotes/EditQuoteLoanCalculator.page').then(convertModule()),
                children: [
                  {
                    path: paths.quotes.loanCalculators.calculator.path,
                    lazy: async () => await import('@/pages/Quotes/EditQuoteLoanCalculator.page').then(convertModule()),
                  },
                ],
              },
              {
                path: paths.quotes.quote.path,
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@/pages/Quotes/QuoteResults.page').then(convertModule()),
                  },
                  {
                    path: paths.quotes.quote.edit.path,
                    lazy: async () => await import('@/pages/Quotes/EditQuoteTemplate.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: paths.marketplace.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/Marketplace/Marketplace.page').then(convertModule()),
              },
              {
                path: paths.marketplace.referralHub.path,
                children: [
                  {
                    index: true,
                    element: <Navigate to={'./agreement'} />,
                  },
                  {
                    path: paths.marketplace.referralHub.agreement.path,
                    errorElement: <ReferralHubAgreementCreateErrorBoundary />,
                    lazy: async () =>
                      await import('@/pages/Marketplace/ReferralHub/ReferralHubAgreementCreate.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.marketplace.referralHub.executed.path,
                    lazy: async () =>
                      await import('@/pages/Marketplace/ReferralHub/ReferralHubAgreementExecuted.page').then(
                        convertModule()
                      ),
                  },
                ],
              },
              {
                path: paths.marketplace.owned.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@/pages/Marketplace/Owned/ReferralHubsOwnedAgreements.page').then(convertModule()),
                  },
                  {
                    path: paths.marketplace.owned.agreement.path,
                    lazy: async () =>
                      await import('@/pages/Marketplace/Owned/ReferralHubAgreementDetails.page').then(convertModule()),
                  },
                  {
                    path: paths.marketplace.owned.agreementUpdate.path,
                    lazy: async () =>
                      await import('@/pages/Marketplace/Owned/ReferralHubAgreementUpdate.page').then(convertModule()),
                  },
                  {
                    path: paths.marketplace.owned.settings.path,
                    lazy: async () =>
                      await import('@/pages/Marketplace/Owned/MarketplaceSettings.page').then(convertModule()),
                  },
                  {
                    path: paths.marketplace.owned.editProfile.path,
                    lazy: async () =>
                      await import('@/pages/Marketplace/Owned/MarketplaceEditProfile.page').then(convertModule()),
                  },
                  {
                    path: paths.marketplace.owned.createReferral.path,
                    lazy: async () =>
                      await import('@/pages/Marketplace/Owned/CreateReferral.page').then(convertModule()),
                  },
                  {
                    path: paths.marketplace.owned.referrals.referral.path,
                    lazy: async () => await import('@/pages/Marketplace/Owned/ViewReferral.page').then(convertModule()),
                  },
                  {
                    path: paths.marketplace.owned.availability.path,
                    lazy: async () =>
                      await import('@/pages/Marketplace/Owned/ReferralHubAvailability.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: `v2/applications/:application`,
            children: [
              {
                index: true,
                element: <ApplicationLoader />,
              },
              {
                element: <NavigationProvider />,
                children: [
                  ...commercialLendingRoutes(),
                  ...individualApplicationRoutes(),
                  ...businessApplicationRoutes(),
                ],
              },
              {
                lazy: async () =>
                  await import('@/pages/Applications/Application/ApplicationLayout.page').then(convertModule()),
                children: [
                  {
                    path: paths.applications.application.loanDetails.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/LoanDetails.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.purchases.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/SecuritiesIndex.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.servicing.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/Servicing.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.applicationDetails.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/ApplicationDetails.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.documents.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/Documents.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.quotes.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/Quotes.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.amortisation.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/Amortisation.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.apiSubmissions.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/ApiSubmissions.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.entities.path,
                    element: <EntitiesLoader />,
                    children: [
                      {
                        path: paths.applications.application.entities.structure.path,
                        lazy: async () =>
                          await import('@/pages/Applications/Application/Entities/EntitiesLayout.page').then(
                            convertModule()
                          ),
                        children: [
                          {
                            index: true,
                            lazy: async () =>
                              await import('@/pages/Applications/Application/Entities/Entities.page').then(
                                convertModule()
                              ),
                          },
                          {
                            path: paths.applications.application.entities.structure.node.path,
                            children: [
                              {
                                path: 'details',
                                element: <IndividualNodeLoader />,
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
                      await import('@/pages/Applications/Application/Feasibility.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.creditPapers.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/CreditPapers.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.primaryScenarioDetails.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/PrimaryScenarioDetails.page').then(
                        convertModule()
                      ),
                  },
                ],
              },
              {
                path: paths.applications.application.ClientPortalConfiguration.path,
                lazy: async () =>
                  await import('@/pages/Applications/Application/ClientPortalConfiguration.page').then(convertModule()),
              },
              {
                path: paths.applications.application.loanCalculator.path,
                lazy: async () =>
                  await import('@/pages/Applications/Application/AmortisationCalculator.page').then(convertModule()),
              },
              {
                path: paths.applications.application.cpdd.path,
                lazy: async () =>
                  await import('@/pages/Applications/Application/GenerateDocuments/EditCpdDocument.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.bid.path,
                lazy: async () =>
                  await import('@/pages/Applications/Application/GenerateDocuments/EditBidDocument.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.applications.application.generateDocuments.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/GenerateDocuments/GenerateDocument.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.generateDocuments.taxInvoiceRequest.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/GenerateDocuments/TaxInvoiceRequest.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.generateDocuments.brokerageOriginationFeeInvoice.path,
                    lazy: async () =>
                      await import(
                        '@/pages/Applications/Application/GenerateDocuments/BrokerageAndOriginationFeeInvoice.page'
                      ).then(convertModule()),
                  },
                ],
              },
              {
                path: paths.applications.application.purchases.path,
                children: [
                  {
                    path: paths.applications.application.purchases.create.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/Purchases/AddSecurity.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.purchases.security.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/Purchases/EditSecurity.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.applications.application.purchases.policy.path,
                    children: [
                      {
                        path: paths.applications.application.purchases.policy.create.path,
                        lazy: async () =>
                          await import('@/pages/Applications/Application/Purchases/AddPolicy.page').then(
                            convertModule()
                          ),
                      },
                      {
                        path: paths.applications.application.purchases.policy.policy.path,
                        lazy: async () =>
                          await import('@/pages/Applications/Application/Purchases/EditPolicy.page').then(
                            convertModule()
                          ),
                      },
                    ],
                  },
                ],
              },
              {
                path: paths.applications.application.quotes.path,
                element: <BrokerHubProvider />,
                children: [
                  {
                    path: paths.applications.application.quotes.new.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/NewApplicationQuote.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.quotes.quote.path,
                    element: <ApplicationQuoteLoader />,
                  },
                ],
              },
              {
                path: paths.applications.application.submitToLender.path,
                lazy: async () =>
                  await import('@/pages/Applications/Application/SubmitToLender.page').then(convertModule()),
              },
              {
                path: paths.applications.application.submissionAcknowledgements.path,
                element: <SubmissionAcknowledgementsLoader />,
              },
              {
                path: paths.applications.application.submitViaApi.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/SubmitViaApi.page').then(convertModule()),
                  },
                  {
                    path: paths.applications.application.submitViaApi.submission.path,
                    lazy: async () =>
                      await import('@/pages/Applications/Application/SubmitViaApiResult.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: paths.commercialLendingCreditPaper.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@/pages/CommercialLendingIndex.page').then(convertModule()),
              },
              {
                path: paths.commercialLendingCreditPaper.create.path,
                lazy: async () => await import('@/pages/CreateCreditPaper.page').then(convertModule()),
              },
            ],
          },
        ],
      },
      {
        path: '/glass-guide',
        element: <Navigate to={paths.tools.glassGuide.href()} />,
      },
      {
        path: '/abn-lookup',
        element: <Navigate to={paths.tools.abnLookup.href()} />,
      },
      {
        path: '/servicing-calculator',
        element: <Navigate to={paths.tools.servicingCalculator.href()} />,
      },
      {
        path: '/ytd-calculator',
        element: <Navigate to={paths.tools.ytdPayCalculator.href()} />,
      },
      {
        path: '/property-development-funding-worksheet',
        element: <Navigate to={paths.tools.propertyDevelopmentFundingWorksheet.href()} />,
      },
      {
        path: '/statement-of-position',
        element: <Navigate to={paths.tools.statementOfPosition.href()} />,
      },
      {
        path: '/bas-calculator',
        element: <Navigate to={paths.tools.basCalculator.href()} />,
      },
    ],
  },
];

export const MainRoutesProvider = ({ queryClient }: { queryClient: QueryClient }) => (
  <RouterProvider router={createBrowserRouter(mainRoutes({ queryClient }))} />
);
