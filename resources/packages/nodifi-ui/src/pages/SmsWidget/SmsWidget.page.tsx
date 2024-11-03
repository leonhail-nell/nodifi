import { CreateSms, SmsMessageList, SmsTemplateDrawer } from '@/components';
import { Modal } from '@/constants';
import { useGetAvailableRecipients, useGetSmsTemplates, useModal, usePaginatedSmsList, useSendSms } from '@/hooks';
import { useNotifications } from '@/providers';
import { CreateSmsSchemaType, createSmsSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const SmsWidgetPage = () => {
  const { application } = useParams();
  const [open, close, isOpen] = useModal(Modal.SmsTemplateDrawer);
  const [rowsPerPage, setRowsPerPage] = useState(50);
  const { addNotification } = useNotifications();

  const { data: sms, hasNextPage } = usePaginatedSmsList(application, rowsPerPage, 1, { useErrorBoundary: true });
  const { data: recipients } = useGetAvailableRecipients(application);
  const { data: templateCategories } = useGetSmsTemplates(application);

  const sendSms = useSendSms(rowsPerPage, application);

  const methods = useForm<CreateSmsSchemaType>({
    resolver: zodResolver(createSmsSchema),
    defaultValues: {
      message: '',
      recipientId: '',
      mobileNumber: '',
    },
    ...(sms
      ? {
          values: {
            message: '',
            recipientId: sms.defaultRecipientId,
            mobileNumber: '',
          },
        }
      : null),
  });
  const { handleSubmit, reset, setValue } = methods;

  const handleSendSmsMessage = useCallback(() => {
    if (sendSms.isLoading) {
      addNotification({
        title: 'Please wait for the current SMS to be sent.',
        severity: 'warning',
      });
      return;
    }

    handleSubmit(
      (data) => {
        sendSms.mutate({
          ...data,
          recipientName: recipients?.find((recipient) => recipient.id === data.recipientId)?.name,
          smsSender: sms?.smsSender ?? 'Nodifi',
        });
        reset();
      },
      (error) =>
        addNotification({
          title: error.recipientId?.message ?? error.message?.message,
          severity: 'error',
        })
    )();
  }, [addNotification, handleSubmit, recipients, reset, sendSms, sms?.smsSender]);

  const handleLoadNextPage = useCallback(() => {
    setRowsPerPage((prev) => prev + 50);
  }, []);

  const handleTemplateSelection = useCallback(
    (template: App.SMS.Data.Responses.Template) => {
      setValue('message', template.text);
      close();
    },
    [close, setValue]
  );

  return (
    <FormProvider {...methods}>
      <Stack spacing={2} height={'100%'} divider={<Divider />} paddingInline={2} paddingBlockEnd={2}>
        <SmsMessageList
          messages={sms?.messages?.data ?? []}
          showLoadMoreButton={hasNextPage}
          loadNextPage={handleLoadNextPage}
          overflow={'auto'}
          flexDirection={'column-reverse'}
        />

        <CreateSms
          recipients={recipients}
          onClickSend={handleSendSmsMessage}
          onClickTemplate={open}
          senderId={sms?.smsSender}
        />
      </Stack>

      <SmsTemplateDrawer
        isOpen={isOpen}
        onClose={close}
        onTemplateClick={handleTemplateSelection}
        templateCategories={templateCategories}
      />
    </FormProvider>
  );
};
