import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { Modal } from '../../../constants';
import {
  useGetIndividualAvailableRecipients,
  useGetIndividualSmsTemplates,
  useModal,
  usePaginatedIndividualSmsList,
  useSendIndividualSms,
  useValidatedParams,
} from '../../../hooks';
import { createSmsSchema, CreateSmsSchemaType } from '../../../schemas';
import { CreateSms } from '../../SmsWidget/CreateSms.component';
import { SmsMessageList } from '../../SmsWidget/SmsMessageList.component';
import { SmsTemplateDrawer } from '../../SmsWidget/SmsTemplateDrawer.component';

export const IndividualSmsContainer = () => {
  const { individual } = useValidatedParams('individual');
  const [open, close, isOpen] = useModal(Modal.SmsTemplateDrawer);
  const [rowsPerPage, setRowsPerPage] = useState(40);
  const [currentTemplateName, setCurrentTemplateName] = useState('');

  const { data: recipients, isLoading: isRecipientsLoading } = useGetIndividualAvailableRecipients(individual);

  const {
    data: sms,
    hasNextPage,
    isLoading: isMessagesLoading,
  } = usePaginatedIndividualSmsList(individual, rowsPerPage, 1);
  const { mutate: sendSms, isPending: isSending } = useSendIndividualSms(rowsPerPage, individual);
  const { data: templateCategories } = useGetIndividualSmsTemplates(individual);

  const methods = useForm<CreateSmsSchemaType>({
    resolver: zodResolver(createSmsSchema),
    defaultValues: { recipientId: '', mobileNumber: '', message: '' },
    ...(recipients?.length
      ? {
          values: {
            recipientId: recipients[0].id ?? '',
            mobileNumber: recipients[0]?.mobilePhone ?? '',
            message: '',
          },
        }
      : {}),
  });

  const { setValue, handleSubmit, control } = methods;

  const recipientId = useWatch({ control, name: 'recipientId' });

  const selectedRecipient = useMemo(
    () => recipients?.find((recipient) => recipient.id === recipientId),
    [recipients, recipientId]
  );

  const handleSendSms = useCallback(
    (data: CreateSmsSchemaType) => {
      if (isSending) return;
      sendSms({
        ...data,
        mobileNumber: selectedRecipient?.mobilePhone,
        recipientName: selectedRecipient?.name ?? null,
        smsSender: sms?.smsSender ?? 'Nodifi',
      });
      setValue('message', '');
    },
    [isSending, selectedRecipient, sendSms, sms?.smsSender, setValue]
  );

  const onSubmit = handleSubmit(handleSendSms, (errors) => console.error('Form errors: ', errors));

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
        disableSend={isSending || !selectedRecipient}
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
