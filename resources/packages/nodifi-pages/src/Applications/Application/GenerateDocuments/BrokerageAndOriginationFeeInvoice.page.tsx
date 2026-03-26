import { zodResolver } from '@hookform/resolvers/zod';
import { Typography } from '@mui/material';
import { EnumsDocumentsBrokerageAndOriginationInvoiceTarget } from '@nodifi/types';
import {
  BrokerageAndOriginationFeeInvoiceForm,
  BrokerageAndOriginationInvoiceSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PayeeDetailsForm,
  brokerageAndOriginationInvoiceSchema,
  lineItemSchemaType,
  useCurrentUser,
  useDownloadBrokerageAndOriginationFeeInvoice,
  useNotifications,
} from '@nodifi/ui';
import { format } from 'date-fns';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router';

const BrokerageAndOriginationFeeInvoice = () => {
  const { data: currentUser, isSuccess } = useCurrentUser();
  const { application } = useParams();
  const { mutate: downloadBrokerage, isPending: downloadBrokerageIsLoading } =
    useDownloadBrokerageAndOriginationFeeInvoice();
  const { addNotification } = useNotifications();

  const methods = useForm<BrokerageAndOriginationInvoiceSchemaType>({
    resolver: zodResolver(brokerageAndOriginationInvoiceSchema),
    defaultValues: {
      brokerageAndOriginationFeeInvoiceForm: {
        invoiceType: [],
        lenderSlug: '',
        invoiceTo: EnumsDocumentsBrokerageAndOriginationInvoiceTarget.Customer,
        invoiceDate: null,
        invoiceReference: '',
        lineItems: [],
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
          invoiceType: [],
          lenderSlug: '',
          invoiceTo: EnumsDocumentsBrokerageAndOriginationInvoiceTarget.Customer,
          invoiceDate: null,
          invoiceReference: '',
          lineItems: [],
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
          lenderSlug: data.brokerageAndOriginationFeeInvoiceForm.lenderSlug,
          invoiceTo: data.brokerageAndOriginationFeeInvoiceForm.invoiceTo,
          invoiceDate: data.brokerageAndOriginationFeeInvoiceForm?.invoiceDate
            ? format(data.brokerageAndOriginationFeeInvoiceForm?.invoiceDate, 'yyyy-MM-dd')
            : '',
          invoiceReference: data.brokerageAndOriginationFeeInvoiceForm.invoiceReference,
          ...data.payeeDetailsForm,
        };

        const searchParams = new URLSearchParams(params);

        data.brokerageAndOriginationFeeInvoiceForm.invoiceType.forEach((type: string) => {
          searchParams.append('invoiceType[]', type);
        });

        data.brokerageAndOriginationFeeInvoiceForm.lineItems.forEach((item: lineItemSchemaType, index: number) => {
          searchParams.append(`lineItems[${index}][type]`, item.type);
          searchParams.append(`lineItems[${index}][description]`, item.description);
          searchParams.append(`lineItems[${index}][priceIncGst]`, item.priceIncGst);
        });

        window.open(`/brokerage-and-origination-invoice/preview?${searchParams.toString()}`, '_blank');
      },
      (errors) => console.error('Form errors:', errors)
    )();
  }, [handleSubmit, application]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={'Documents'} to={'..'} />}
          title={'Brokerage and Origination Fee Invoice'}
          subtitle={
            <Typography color={'textSecondary'}>
              Complete the fields below to generate a tax invoice document which can be used for brokerage or
              origination fees.
            </Typography>
          }
        />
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

export default BrokerageAndOriginationFeeInvoice;
