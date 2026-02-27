import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Modal } from '../../../constants';
import {
  useGetIndividual,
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

  const { data: individualData } = useGetIndividual(individual, true);

  const {
    data: sms,
    hasNextPage,
    isLoading: isMessagesLoading,
  } = usePaginatedIndividualSmsList(individual, rowsPerPage, 1);
  const { mutateAsync: sendSms, isPending: isSending } = useSendIndividualSms(rowsPerPage, individual);
  const { data: templateCategories } = useGetIndividualSmsTemplates(individual);

  const recipients = useMemo<App.SMS.Data.Responses.RecipientData[]>(() => {
    if (!individualData) return [];

    return [{ id: individual ?? null, name: individualData.fullname, mobilePhone: individualData.phone ?? '' }];
  }, [individual, individualData]);

  const methods = useForm<CreateSmsSchemaType>({
    resolver: zodResolver(createSmsSchema),
    defaultValues: { recipientId: individual ?? '', mobileNumber: '', message: '' },
  });
  const { setValue, handleSubmit } = methods;

  const handleSendSms = useCallback(
    async (data: CreateSmsSchemaType) => {
      if (isSending) return;

      try {
        await sendSms({
          message: data.message,
          recipientName: individualData?.fullname ?? null,
          smsSender: sms?.smsSender ?? 'Nodifi',
        });

        setValue('message', '');
      } catch (error) {
        console.error('Failed to send SMS:', error);
      }
    },
    [isSending, sendSms, sms?.smsSender, setValue, individualData?.fullname]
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

  if (isMessagesLoading) {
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
        recipients={recipients}
        senderId={sms?.smsSender}
        onClickSend={onSubmit}
        onClickTemplate={open}
        disableRecipientSelection
        disableSend={!individualData?.phone}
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
