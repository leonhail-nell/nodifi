import { zodResolver } from '@hookform/resolvers/zod';
import { Typography } from '@mui/material';
import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  EnumsDocumentsBrokerageAndOriginationInvoiceType,
} from '@nodifi/types';
import { format } from 'date-fns';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import {
  BrokerageAndOriginationFeeInvoiceForm,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PayeeDetailsForm,
} from '../../../../../components';
import { useCurrentUser, useDownloadBrokerageAndOriginationFeeInvoice } from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { BrokerageAndOriginationInvoiceSchemaType, brokerageAndOriginationInvoiceSchema } from '../../../../../schemas';

export const BrokerageAndOriginationFeeInvoiceIndex = () => {
  const { data: currentUser, isSuccess } = useCurrentUser();
  const { application } = useParams();
  const { mutate: downloadBrokerage, isLoading: downloadBrokerageIsLoading } =
    useDownloadBrokerageAndOriginationFeeInvoice();
  const { addNotification } = useNotifications();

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
          invoiceType: null,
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

  const handleDownload = useCallback(async () => {
    handleSubmit(
      (formData) => {
        const { brokerageAndOriginationFeeInvoiceForm, payeeDetailsForm } = formData;

        downloadBrokerage(
          { applicationGuid: application, ...brokerageAndOriginationFeeInvoiceForm, ...payeeDetailsForm },
          {
            onError: () =>
              addNotification({ title: 'Failed to download Brokerage and Origination Fee Invoice', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors:', errors)
    )();
  }, [downloadBrokerage, application, handleSubmit, addNotification]);

  const handlePreview = useCallback(() => {
    handleSubmit(
      (data) => {
        const params: Record<string, string> = {
          applicationGuid: application ?? '',
          invoiceType:
            data.brokerageAndOriginationFeeInvoiceForm.invoiceType ??
            EnumsDocumentsBrokerageAndOriginationInvoiceType.Brokerage,
          lenderSlug: data.brokerageAndOriginationFeeInvoiceForm.lenderSlug,
          invoiceTo: data.brokerageAndOriginationFeeInvoiceForm.invoiceTo,
          invoiceDate: data.brokerageAndOriginationFeeInvoiceForm?.invoiceDate
            ? format(data.brokerageAndOriginationFeeInvoiceForm?.invoiceDate, 'yyyy-MM-dd')
            : '',
          invoiceReference: data.brokerageAndOriginationFeeInvoiceForm.invoiceReference,
          lineItemDescription: data.brokerageAndOriginationFeeInvoiceForm.lineItemDescription,
          priceIncGst: data.brokerageAndOriginationFeeInvoiceForm.priceIncGst,
          ...data.payeeDetailsForm,
        };

        const queryString = new URLSearchParams(params).toString();

        window.open(`/brokerage-and-origination-invoice/preview?${queryString}`, '_blank');
      },
      (errors) => console.error('Form errors:', errors)
    )();
  }, [handleSubmit, application]);

  return (
    <PageContainer size={'md'}>
      <PageHeader>
        <NavigationBack label={'Documents'} to={'..'} />
        <PageTitle title={'Brokerage and Origination Fee Invoice'} />
        <Typography>
          Complete the fields below to generate a tax invoice document which can be used for brokerage or origination
          fees.
        </Typography>
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <BrokerageAndOriginationFeeInvoiceForm application={application ?? ''} />
          <PayeeDetailsForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Download PDF',
          onClick: handleDownload,
          buttonProps: {
            loading: downloadBrokerageIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Preview PDF',
          onClick: handlePreview,
        }}
      />
    </PageContainer>
  );
};
export default BrokerageAndOriginationFeeInvoiceIndex;
