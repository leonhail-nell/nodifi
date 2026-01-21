import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { SMSEnumsSmsStatus } from '@nodifi/types';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useApplicationBarSms, useRouteHandle } from '../../../hooks';
import { createSmsSchema, CreateSmsSchemaType } from '../../../schemas';
import { CreateSms } from '../../SmsWidget/CreateSms.component';
import { SmsMessageList } from '../../SmsWidget/SmsMessageList.component';
import { SmsTemplateDrawer } from '../../SmsWidget/SmsTemplateDrawer.component';

// Mock data for Individual context (until backend supports Individual SMS)
const mockSmsMessages: App.SMS.Data.Responses.SmsData[] = [
  {
    to: 'John Smith',
    smsSender: 'Nodifi',
    messages: [
      {
        id: 'mock-1',
        message:
          'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam pretium eget dui vel interdum. Morbi tempus laoreet velit, at semper arcu accumsan in. In et maximus nulla, vitae rutrum lorem.',
        status: SMSEnumsSmsStatus.Delivered,
        deliveredAt: '2024-01-01T10:31:00Z',
      },
      {
        id: 'mock-2',
        message: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam pretium eget dui vel interdum.',
        status: SMSEnumsSmsStatus.WrongNumber,
        deliveredAt: '2024-01-01T10:31:00Z',
      },
    ],
  },
  {
    to: 'Jennifer Smith',
    smsSender: '[senderid]',
    messages: [
      {
        id: 'mock-3',
        message: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        status: SMSEnumsSmsStatus.FailedToSend,
        deliveredAt: '2024-01-01T10:31:00Z',
      },
    ],
  },
];

const mockRecipients: App.SMS.Data.Responses.RecipientData[] = [
  { id: '1', name: 'John Smith', mobilePhone: '0412345678' },
  { id: '2', name: 'Jennifer Smith (Broker Co)', mobilePhone: '0498765432' },
];

const mockTemplateCategories: App.SMS.Data.Responses.TemplateCategory[] = [
  {
    id: 'cat-1',
    name: 'General',
    templates: [
      { id: 'tmpl-1', name: 'Greeting', text: 'Hi {name}, thank you for your enquiry.' },
      { id: 'tmpl-2', name: 'Follow Up', text: 'Hi {name}, just following up on your application.' },
    ],
  },
];

export const SMSContent = () => {
  const { application, individual } = useParams();
  const { context } = useRouteHandle();
  const [isTemplateDrawerOpen, setIsTemplateDrawerOpen] = useState(false);

  const { messages, recipients, templates, isLoading, hasNextPage, loadNextPage, sendSms, isSending } =
    useApplicationBarSms({
      context,
      applicationId: application,
      individualId: individual,
      mockData: {
        messages: mockSmsMessages,
        recipients: mockRecipients,
        templates: mockTemplateCategories,
      },
    });

  const methods = useForm<CreateSmsSchemaType>({
    resolver: zodResolver(createSmsSchema),
    defaultValues: {
      recipientId: '',
      mobileNumber: '',
      message: '',
    },
  });

  const handleSendSms = useCallback(
    async (data: CreateSmsSchemaType) => {
      if (isSending) return;

      const selectedRecipient = recipients.find((r) => r.id === data.recipientId);

      try {
        await sendSms({
          ...data,
          recipientName: selectedRecipient?.name ?? null,
          smsSender: 'Nodifi',
        });

        methods.reset();
      } catch (error) {
        console.error('Failed to send SMS:', error);
      }
    },
    [isSending, methods, recipients, sendSms]
  );

  const onSubmit = methods.handleSubmit(handleSendSms);

  const handleTemplateClick = useCallback(
    (template: App.SMS.Data.Responses.Template) => {
      methods.setValue('message', template.text);
      setIsTemplateDrawerOpen(false);
    },
    [methods]
  );

  if (isLoading) {
    return (
      <Stack alignItems="center" justifyContent="center" flexGrow={1}>
        <Typography color="text.secondary">Loading messages...</Typography>
      </Stack>
    );
  }

  return (
    <FormProvider {...methods}>
      <Stack
        sx={{
          height: '100%',
          display: 'flex',
          flexDirection: 'column',
        }}
      >
        <Typography variant="h6" sx={{ flexShrink: 0, mb: 1 }}>
          SMS
        </Typography>

        <SmsMessageList
          messages={messages}
          showLoadMoreButton={hasNextPage}
          loadNextPage={loadNextPage}
          sx={{ flexGrow: 1, overflow: 'auto', mb: 2 }}
        />

        <CreateSms
          recipients={recipients}
          senderId="Nodifi"
          onClickSend={onSubmit}
          onClickTemplate={() => setIsTemplateDrawerOpen(true)}
          sx={{ flexShrink: 0 }}
        />

        <SmsTemplateDrawer
          isOpen={isTemplateDrawerOpen}
          onClose={() => setIsTemplateDrawerOpen(false)}
          onTemplateClick={handleTemplateClick}
          templateCategories={templates}
        />
      </Stack>
    </FormProvider>
  );
};
