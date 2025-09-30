import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack } from '@mui/material';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { CreateSms, SmsMessageList, SmsTemplateDrawer } from '../../../components';
import { Modal } from '../../../constants';
import {
  useGetAvailableRecipients,
  useGetSmsTemplates,
  useModal,
  usePaginatedSmsList,
  useSendSms,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { CreateSmsSchemaType, createSmsSchema } from '../../../schemas';

export const SmsWidgetPage = () => {
  const { application } = useParams();
  const [open, close, isOpen] = useModal(Modal.SmsTemplateDrawer);
  const [rowsPerPage, setRowsPerPage] = useState(50);
  const [currentTemplateName, setCurrentTemplateName] = useState('');
  const { addNotification } = useNotifications();
  const { data: sms, hasNextPage } = usePaginatedSmsList(application, rowsPerPage, 1, { useErrorBoundary: true });
  const { data: recipients } = useGetAvailableRecipients(application);
  const { mutate: sendSms, isLoading: isSendSmsLoading } = useSendSms(rowsPerPage, application);

  const methods = useForm<CreateSmsSchemaType>({
    resolver: zodResolver(createSmsSchema),
    defaultValues: {
      message: '',
      recipientId: '',
      mobileNumber: '',
    },
    mode: 'onChange',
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

  const { handleSubmit, reset, setValue, control } = methods;

  const peopleId = useWatch({ control, name: 'recipientId' });

  const { data: templateCategories } = useGetSmsTemplates(application, peopleId);

  const handleSendSmsMessage = useCallback(() => {
    if (isSendSmsLoading) {
      addNotification({
        title: 'Please wait for the current SMS to be sent.',
        severity: 'warning',
      });
      return;
    }

    handleSubmit(
      (data) => {
        sendSms({
          ...data,
          recipientName: recipients?.find((recipient) => recipient.id === data.recipientId)?.name,
          smsSender: sms?.smsSender ?? 'Nodifi',
        });
        reset();
      },
      (errors) => {
        addNotification({
          title: errors.recipientId?.message ?? errors.message?.message,
          severity: 'error',
        });
        console.error('Form errors: ', errors);
      }
    )();
  }, [addNotification, handleSubmit, recipients, reset, sendSms, , isSendSmsLoading, sms?.smsSender]);

  const handleLoadNextPage = useCallback(() => {
    setRowsPerPage((prev) => prev + 50);
  }, []);

  const handleTemplateSelection = useCallback(
    (template: App.SMS.Data.Responses.Template) => {
      setCurrentTemplateName(template.name);
      setValue('message', template.text);
      close();
    },
    [close, setValue, setCurrentTemplateName]
  );

  useEffect(() => {
    const updatedTemplate = templateCategories
      ?.flatMap((category) => category.templates)
      .find((template) => template.name === currentTemplateName);

    setCurrentTemplateName(updatedTemplate?.name || currentTemplateName);
    setValue('message', updatedTemplate?.text || '');
  }, [currentTemplateName, templateCategories, setValue, setCurrentTemplateName]);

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
