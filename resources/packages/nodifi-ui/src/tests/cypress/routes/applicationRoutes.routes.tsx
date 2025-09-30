import { RouteObject } from 'react-router-dom';
import { ApplicationErrorBoundary } from '../../../components';
import { ApplicationNavigationProvider, BrokerHubProvider } from '../../../providers';
import { AmortisationCalculator } from '../pages/AmortisationCalculator.page';
import NewApplicationQuote from '../pages/ApplicationQuotes/NewApplicationQuote.page';
import Amortisation from '../pages/Applications/Amortisation.page';
import { ApiSubmissions } from '../pages/Applications/ApiSubmissions.page';
import ApplicationDetails from '../pages/Applications/ApplicationDetails.page';
import ApplicationLayout from '../pages/Applications/ApplicationLayout.page';
import CreditPapers from '../pages/Applications/CreditPapers.page';
import BrokerageAndOriginationFeeInvoiceIndex from '../pages/Applications/Documents/BrokerageAndOriginationFeeInvoice.page';
import Documents from '../pages/Applications/Documents/Documents.page';
import EditBidDocument from '../pages/Applications/Documents/EditBidDocument.component';
import EditCpdDocument from '../pages/Applications/Documents/EditCpdDocument.page';
import GenerateDocument from '../pages/Applications/Documents/GenerateDocument.page';
import TaxInvoiceRequestIndex from '../pages/Applications/Documents/TaxInvoiceRequest.page';
import Entities from '../pages/Applications/Entities/Entities.page';
import EntitiesLayout from '../pages/Applications/Entities/EntitiesLayout.page';
import Feasibility from '../pages/Applications/Feasibility.page';
import LoanDetails from '../pages/Applications/LoanDetails.page';
import PrimaryScenarioDetails from '../pages/Applications/PrimaryScenarioDetails.page';
import Quotes from '../pages/Applications/Quotes.page';
import { AddPolicy } from '../pages/Applications/Securities/AddPolicy.page';
import AddSecurity from '../pages/Applications/Securities/AddSecurity.page';
import { EditPolicy } from '../pages/Applications/Securities/EditPolicy.page';
import EditSecurity from '../pages/Applications/Securities/EditSecurity.page';
import SecuritiesIndex from '../pages/Applications/Securities/SecuritiesIndex.page';
import Servicing from '../pages/Applications/Servicing.page';
import SubmitToLender from '../pages/Applications/SubmitToLender.page';
import SubmitViaApi from '../pages/Applications/SubmitViaApi.page';
import { SubmitViaApiResult } from '../pages/Applications/SubmitViaApiResult.page';
import { CommercialLendingIndex } from '../pages/CommercialLending/CommercialLendingIndex.page';
import { CreateCreditPaper } from '../pages/CreateCreditPaper.page';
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
        element: <ApplicationNavigationProvider />,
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
        element: <AmortisationCalculator />,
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
