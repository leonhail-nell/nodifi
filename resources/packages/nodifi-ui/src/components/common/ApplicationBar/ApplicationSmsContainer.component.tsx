import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { Modal } from '../../../constants';
import {
  useGetAvailableRecipients,
  useGetSmsTemplates,
  useModal,
  usePaginatedSmsList,
  useSendSms,
  useValidatedParams,
} from '../../../hooks';
import { createSmsSchema, CreateSmsSchemaType } from '../../../schemas';
import { CreateSms } from '../../SmsWidget/CreateSms.component';
import { SmsMessageList } from '../../SmsWidget/SmsMessageList.component';
import { SmsTemplateDrawer } from '../../SmsWidget/SmsTemplateDrawer.component';

export const ApplicationSmsContainer = () => {
  const { application } = useValidatedParams('application');
  const [open, close, isOpen] = useModal(Modal.SmsTemplateDrawer);
  const [rowsPerPage, setRowsPerPage] = useState(40);
  const [currentTemplateName, setCurrentTemplateName] = useState('');

  const { data: sms, hasNextPage, isLoading: isMessagesLoading } = usePaginatedSmsList(application, rowsPerPage, 1);
  const { data: recipients, isLoading: isRecipientsLoading } = useGetAvailableRecipients(application);
  const { mutateAsync: sendSms, isPending: isSending } = useSendSms(rowsPerPage, application);

  const methods = useForm<CreateSmsSchemaType>({
    resolver: zodResolver(createSmsSchema),
    defaultValues: { recipientId: '', mobileNumber: '', message: '' },
    ...(sms ? { values: { message: '', recipientId: sms.defaultRecipientId, mobileNumber: '' } } : null),
  });

  const { setValue, control, handleSubmit } = methods;

  const peopleId = useWatch({ control: control, name: 'recipientId' });
  const { data: templateCategories } = useGetSmsTemplates(application, peopleId);

  const handleSendSms = useCallback(
    async (data: CreateSmsSchemaType) => {
      if (isSending) return;

      const selectedRecipient = recipients?.find((r) => r.id === data.recipientId);

      try {
        await sendSms({
          ...data,
          recipientName: selectedRecipient?.name ?? null,
          smsSender: sms?.smsSender ?? 'Nodifi',
        });

        setValue('message', '');
      } catch (error) {
        console.error('Failed to send SMS:', error);
      }
    },
    [isSending, recipients, sendSms, sms?.smsSender, setValue]
  );

  const onSubmit = handleSubmit(handleSendSms);

  const handleTemplateClick = useCallback(
    (template: App.SMS.Data.Responses.Template) => {
      setCurrentTemplateName(template.name);
      setValue('message', template.text);
      close();
    },
    [setValue, close]
  );

  const handleLoadNextPage = useCallback(() => {
    setRowsPerPage((prev) => prev + 40);
  }, []);

  useEffect(() => {
    const updatedTemplate = templateCategories
      ?.flatMap((category) => category.templates)
      .find((template) => template.name === currentTemplateName);

    setCurrentTemplateName(updatedTemplate?.name || currentTemplateName);
    setValue('message', updatedTemplate?.text || '');
  }, [currentTemplateName, templateCategories, setValue]);

  if (isMessagesLoading || isRecipientsLoading) {
    return (
      <Stack alignItems="center" justifyContent="center" flexGrow={1}>
        <Typography color="text.secondary">Loading messages...</Typography>
      </Stack>
    );
  }

  return (
    <FormProvider {...methods}>
      <SmsMessageList
        messages={sms?.messages?.data ?? []}
        showLoadMoreButton={hasNextPage}
        loadNextPage={handleLoadNextPage}
        flexDirection={'column-reverse'}
        sx={{ flexGrow: 1, overflow: 'auto', mb: 2 }}
      />

      <CreateSms
        recipients={recipients ?? []}
        senderId={sms?.smsSender}
        onClickSend={onSubmit}
        onClickTemplate={open}
        sx={{ flexShrink: 0 }}
      />

      <SmsTemplateDrawer
        isOpen={isOpen}
        onClose={close}
        onTemplateClick={handleTemplateClick}
        templateCategories={templateCategories}
      />
    </FormProvider>
  );
};
