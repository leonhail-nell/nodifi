import { RouteObject } from 'react-router-dom';
import { ApplicationErrorBoundary } from '../components';
import {
  AddSecurity,
  Amortisation,
  AmortisationCalculatorPage,
  ApiSubmissions,
  ApplicationDetails,
  ApplicationLayout,
  BrokerageAndOriginationFeeInvoiceIndex,
  CommercialLendingIndex,
  CreateCreditPaper,
  CreditPapers,
  Documents,
  EditBidDocument,
  EditCpdDocument,
  EditSecurity,
  Entities,
  EntitiesLayout,
  Feasibility,
  GenerateDocument,
  LoanDetails,
  NewApplicationQuote,
  PrimaryScenarioDetails,
  Quotes,
  SecuritiesIndex,
  Servicing,
  SubmitToLender,
  SubmitViaApi,
  SubmitViaApiResult,
  TaxInvoiceRequestIndex,
} from '../pages';
import { AddPolicy } from '../pages/Applications/Securities/AddPolicy.page';
import { EditPolicy } from '../pages/Applications/Securities/EditPolicy.page';
import { BrokerHubProvider, NavigationProvider } from '../providers';
import { businessApplicationRoutes } from './businessApplication.routes';
import { commercialLendingRoutes } from './commercialLending.routes';
import { individualApplicationRoutes } from './individualApplication.routes';
import { ApplicationLoader } from './loaders/ApplicationLoader.loader';
import { ApplicationQuoteLoader } from './loaders/ApplicationQuoteLoader.loader';
import { EntitiesLoader } from './loaders/EntitiesLoader.loader';
import { IndividualNodeLoader } from './loaders/IndividualNodeLoader.loader';
import { SubmissionAcknowledgementsLoader } from './loaders/SubmissionAcknowledgementsLoader.loader';

export const applicationRoutes = (): RouteObject[] => [
  {
    path: `v2/applications/:application`,
    errorElement: <ApplicationErrorBoundary />,
    children: [
      {
        index: true,
        element: <ApplicationLoader />,
      },
      {
        element: <NavigationProvider />,
        children: [...commercialLendingRoutes(), ...individualApplicationRoutes(), ...businessApplicationRoutes()],
      },
      {
        element: <ApplicationLayout />,
        children: [
          {
            path: 'loan-details',
            element: <LoanDetails />,
          },
          {
            path: 'purchases',
            element: <SecuritiesIndex />,
          },
          {
            path: 'servicing',
            element: <Servicing />,
          },
          {
            path: 'application',
            element: <ApplicationDetails />,
          },
          {
            path: 'documents',
            element: <Documents />,
          },
          {
            path: 'quotes',
            element: <Quotes />,
          },
          {
            path: 'amortisation',
            element: <Amortisation />,
          },
          {
            path: 'api-submissions',
            element: <ApiSubmissions />,
          },
          {
            path: 'entities',
            element: <EntitiesLoader />,
            children: [
              {
                path: ':structure',
                element: <EntitiesLayout />,
                children: [
                  {
                    index: true,
                    element: <Entities />,
                  },
                  {
                    path: ':node',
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
            path: 'feasibility',
            element: <Feasibility />,
          },
          {
            path: 'credit-papers',
            element: <CreditPapers />,
          },
          {
            path: 'primary-scenario-details',
            element: <PrimaryScenarioDetails />,
          },
        ],
      },
      {
        path: 'loan-calculator',
        element: <AmortisationCalculatorPage />,
      },
      {
        path: 'cpdd',
        element: <EditCpdDocument />,
      },
      {
        path: 'bid',
        element: <EditBidDocument />,
      },
      {
        path: 'generate-documents',
        children: [
          {
            index: true,
            element: <GenerateDocument />,
          },
          {
            path: 'tax-invoice-request',
            element: <TaxInvoiceRequestIndex />,
          },
          {
            path: 'brokerage-origination-fee-invoice',
            element: <BrokerageAndOriginationFeeInvoiceIndex />,
          },
        ],
      },
      {
        path: 'purchases',
        children: [
          {
            path: 'create',
            element: <AddSecurity />,
          },
          {
            path: ':security',
            element: <EditSecurity />,
          },
          {
            path: 'policy',
            children: [
              {
                path: 'create',
                element: <AddPolicy />,
              },
              {
                path: ':policy',
                element: <EditPolicy />,
              },
            ],
          },
        ],
      },
      {
        path: 'quotes',
        element: <BrokerHubProvider />,
        children: [
          {
            path: 'new',
            element: <NewApplicationQuote />,
          },
          {
            path: ':quote',
            element: <ApplicationQuoteLoader />,
          },
        ],
      },
      {
        path: 'submit-to-lender',
        element: <SubmitToLender />,
      },
      {
        path: 'submission-acknowledgements',
        element: <SubmissionAcknowledgementsLoader />,
      },
      {
        path: 'submit-via-api',
        children: [
          {
            index: true,
            element: <SubmitViaApi />,
          },
          {
            path: ':submission',
            element: <SubmitViaApiResult />,
          },
        ],
      },
    ],
  },
  {
    path: 'credit-paper',
    children: [
      {
        index: true,
        element: <CommercialLendingIndex />,
      },
      {
        path: 'create',
        element: <CreateCreditPaper />,
      },
    ],
  },
];
