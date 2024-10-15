import {
  BrokerageAndOriginationFeeInvoiceForm,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useDownloadBrokerageAndOriginationFeeInvoice } from '@/hooks';
import { useNotifications } from '@/providers';
import { BrokerageAndOriginationInvoiceIndexSchemaType, brokerageAndOriginationInvoiceIndexSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Typography } from '@mui/material';
import { format } from 'date-fns';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const BrokerageAndOriginationFeeInvoiceIndex = () => {
  const { application } = useParams();
  const { mutate: downloadBrokerage, isLoading: downloadBrokerageIsLoading } =
    useDownloadBrokerageAndOriginationFeeInvoice();
  const { addNotification } = useNotifications();

  const methods = useForm<BrokerageAndOriginationInvoiceIndexSchemaType>({
    resolver: zodResolver(brokerageAndOriginationInvoiceIndexSchema),
    defaultValues: {
      brokerageAndOriginationFeeInvoiceForm: {
        invoiceType: undefined,
        lenderSlug: '',
        invoiceTo: undefined,
        invoiceDate: null,
        invoiceReference: '',
        lineItemDescription: '',
        priceIncGst: '',
      },
    },
    mode: 'onBlur',
  });

  const { handleSubmit } = methods;

  const handleDownload = useCallback(async () => {
    handleSubmit(
      (formData) => {
        const { brokerageAndOriginationFeeInvoiceForm: data } = formData;

        downloadBrokerage(
          { applicationGuid: application, ...data },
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
          invoiceType: data.brokerageAndOriginationFeeInvoiceForm.invoiceType,
          lenderSlug: data.brokerageAndOriginationFeeInvoiceForm.lenderSlug,
          invoiceTo: data.brokerageAndOriginationFeeInvoiceForm.invoiceTo,
          invoiceDate: data.brokerageAndOriginationFeeInvoiceForm?.invoiceDate
            ? format(data.brokerageAndOriginationFeeInvoiceForm?.invoiceDate, 'yyyy-MM-dd')
            : '',
          invoiceReference: data.brokerageAndOriginationFeeInvoiceForm.invoiceReference,
          lineItemDescription: data.brokerageAndOriginationFeeInvoiceForm.lineItemDescription,
          priceIncGst: data.brokerageAndOriginationFeeInvoiceForm.priceIncGst,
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
