import { CreateSms, SmsMessageList } from '@/components';
import { useGetAvailableRecipients, usePaginatedSmsList, useSendSms } from '@/hooks';
import { useNotifications } from '@/providers';
import { CreateSmsSchemaType, createSmsSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const SmsWidgetPage = () => {
  const { application } = useParams();
  const [rowsPerPage, setRowsPerPage] = useState(50);
  const { addNotification } = useNotifications();

  const { data: sms, hasNextPage } = usePaginatedSmsList(application, rowsPerPage);
  const { data: recipients } = useGetAvailableRecipients(application);
  const sendSms = useSendSms(rowsPerPage, application);

  const methods = useForm<CreateSmsSchemaType>({
    resolver: zodResolver(createSmsSchema),
    defaultValues: {
      message: '',
      recipientId: '',
      mobileNumber: '',
    },
  });
  const { handleSubmit, reset } = methods;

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

  return (
    <FormProvider {...methods}>
      <Stack spacing={2} height={'100%'} divider={<Divider />}>
        <SmsMessageList
          messages={sms?.messages?.data ?? []}
          showLoadMoreButton={hasNextPage}
          loadNextPage={handleLoadNextPage}
          overflow={'auto'}
          flexDirection={'column-reverse'}
        />

        <CreateSms recipients={recipients} onClickSend={handleSendSmsMessage} senderId={sms?.smsSender} height={250} />
      </Stack>
    </FormProvider>
  );
};
