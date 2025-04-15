import { zodResolver } from '@hookform/resolvers/zod';
import { maskitoParseNumber } from '@maskito/kit';
import { Typography } from '@mui/material';
import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  EnumsDocumentsBrokerageAndOriginationInvoiceType,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType,
} from '@nodifi/types';
import { ReactElement, useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import {
  BrokerageAndOriginationFeeInvoiceForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PayeeDetailsForm,
} from '../components';
import { useCurrentUser } from '../hooks';
import { BrokerageAndOriginationInvoiceSchemaType, brokerageAndOriginationInvoiceSchema } from '../schemas';

export type BrokerageAndOriginationInvoiceDownloadType = 'Preview' | 'Download';

interface BrokerageAndOriginationFeeInvoicePayload {
  invoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType | null;
  lenderSlug: string;
  invoiceTo: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget;
  invoiceDate: Date | null;
  invoiceReference: string;
  lineItemDescription: string;
  priceIncGst: string;
  accountName?: string;
  accountBsb?: string;
  accountNumber?: string;
}

interface BrokerageAndOriginationFeeInvoiceProps {
  application: string;
  onClickPreview: (payload: BrokerageAndOriginationFeeInvoicePayload) => void;
  onClickDownload: (payload: BrokerageAndOriginationFeeInvoicePayload) => void;
}

export const BrokerageAndOriginationFeeInvoice = ({
  application,
  onClickPreview,
  onClickDownload,
}: BrokerageAndOriginationFeeInvoiceProps): ReactElement => {
  const { data: currentUser, isSuccess, isLoading } = useCurrentUser();

  const methods = useForm<BrokerageAndOriginationInvoiceSchemaType>({
    resolver: zodResolver(brokerageAndOriginationInvoiceSchema),
    defaultValues: {
      brokerageAndOriginationFeeInvoiceForm: {
        invoiceType: null,
        lenderSlug: '',
        invoiceTo: EnumsDocumentsBrokerageAndOriginationInvoiceTarget.Customer,
        invoiceDate: null,
        invoiceReference: '',
        lineItemDescription: '',
        priceIncGst: '',
      },
      payeeDetailsForm: {
        accountName: '',
        accountBsb: '',
        accountNumber: '',
      },
    },
    mode: 'onBlur',
    ...(isSuccess && {
      values: {
        brokerageAndOriginationFeeInvoiceForm: {
          invoiceType: EnumsDocumentsBrokerageAndOriginationInvoiceType.Brokerage,
          lenderSlug: '',
          invoiceTo: EnumsDocumentsBrokerageAndOriginationInvoiceTarget.Customer,
          invoiceDate: null,
          invoiceReference: '',
          lineItemDescription: '',
          priceIncGst: '',
        },
        payeeDetailsForm: {
          accountName: currentUser.user.defaultGroup?.accountName ?? '',
          accountBsb: currentUser.user.defaultGroup?.bsbNumber ?? '',
          accountNumber: currentUser.user.defaultGroup?.accountNumber ?? '',
        },
      },
    }),
  });

  const { handleSubmit } = methods;

  const handlePreviewAndDownload = useCallback(
    (type: BrokerageAndOriginationInvoiceDownloadType) => {
      handleSubmit(
        (data) => {
          const payload = {
            ...data.brokerageAndOriginationFeeInvoiceForm,
            ...data.payeeDetailsForm,
            priceIncGst: String(maskitoParseNumber(data.brokerageAndOriginationFeeInvoiceForm.priceIncGst)),
          };

          if (type === 'Preview') {
            onClickPreview(payload);
          }

          if (type === 'Download') {
            onClickDownload(payload);
          }
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [handleSubmit, onClickPreview, onClickDownload]
  );

  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title={'Tax Invoice'} />
        <Typography marginBottom={2} variant="body1">
          Complete the fields below to generate a tax invoice document which can be used for brokerage or origination
          fees.
        </Typography>
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <FormProvider {...methods}>
          <BrokerageAndOriginationFeeInvoiceForm application={application} />
          <PayeeDetailsForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Download PDF',
          onClick: () => handlePreviewAndDownload('Download'),
        }}
        secondaryAction={{
          text: 'Preview PDF',
          onClick: () => handlePreviewAndDownload('Preview'),
        }}
      />
    </PageContainer>
  );
};
