import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { useCallback, useMemo } from 'react';
import { CreateSmsSchemaType } from '../schemas';
import { useGetAvailableRecipients } from './SmsWidget/useGetAvailableRecipients';
import { useGetSmsTemplates } from './SmsWidget/useGetSmsTemplates';
import { usePaginatedSmsList } from './SmsWidget/usePaginatedSmsList';
import { useSendSms } from './SmsWidget/useSendSms';

interface MockData {
  messages: App.SMS.Data.Responses.SmsData[];
  recipients: App.SMS.Data.Responses.RecipientData[];
  templates: App.SMS.Data.Responses.TemplateCategory[];
}

interface UseApplicationBarSmsOptions {
  context?: string;
  applicationId?: string;
  individualId?: string;
  mockData?: MockData;
  rowsPerPage?: number;
}

export const useApplicationBarSms = ({
  context,
  applicationId,
  mockData,
  rowsPerPage = 40,
}: UseApplicationBarSmsOptions) => {
  const isApplicationContext = context !== paths.individuals.path;

  // Application context - use real hooks
  const applicationSmsQuery = usePaginatedSmsList(isApplicationContext ? applicationId : undefined, rowsPerPage, 1);
  const applicationRecipients = useGetAvailableRecipients(isApplicationContext ? applicationId : undefined);
  const applicationSendMutation = useSendSms(rowsPerPage, applicationId);
  const applicationTemplates = useGetSmsTemplates(applicationId, undefined);

  // For Individual context - use mock data passed from component
  const individualMockData = useMemo(() => {
    if (isApplicationContext || !mockData) return null;
    return {
      messages: mockData.messages,
      recipients: mockData.recipients,
      templates: mockData.templates,
      hasNextPage: false,
      isLoading: false,
    };
  }, [isApplicationContext, mockData]);

  // Unified interface - memoized for performance
  const messages = useMemo(
    () =>
      isApplicationContext ? (applicationSmsQuery.data?.messages?.data ?? []) : (individualMockData?.messages ?? []),
    [isApplicationContext, applicationSmsQuery.data?.messages?.data, individualMockData?.messages]
  );

  const recipients = useMemo(
    () => (isApplicationContext ? (applicationRecipients.data ?? []) : (individualMockData?.recipients ?? [])),
    [isApplicationContext, applicationRecipients.data, individualMockData?.recipients]
  );

  const templates = useMemo(
    () => (isApplicationContext ? (applicationTemplates.data ?? []) : (individualMockData?.templates ?? [])),
    [isApplicationContext, applicationTemplates.data, individualMockData?.templates]
  );

  const isLoading = useMemo(
    () => (isApplicationContext ? applicationSmsQuery.isLoading || applicationRecipients.isLoading : false),
    [isApplicationContext, applicationSmsQuery.isLoading, applicationRecipients.isLoading]
  );

  const hasNextPage = useMemo(
    () => (isApplicationContext ? applicationSmsQuery.hasNextPage : false),
    [isApplicationContext, applicationSmsQuery.hasNextPage]
  );

  const loadNextPage = useCallback(() => {
    if (isApplicationContext) {
      // Would need pagination state management
    }
    // For individual context, mock data has no pagination
  }, [isApplicationContext]);

  const sendSms = useCallback(
    async (data: CreateSmsSchemaType & { recipientName?: string | null; smsSender: string }) => {
      if (isApplicationContext && applicationId) {
        return applicationSendMutation.mutateAsync(data);
      }
      // Mock send for Individual - just log
      console.log('Mock SMS send:', data);
      return Promise.resolve();
    },
    [isApplicationContext, applicationId, applicationSendMutation]
  );

  const isSending = isApplicationContext ? applicationSendMutation.isPending : false;

  return {
    messages,
    recipients,
    templates,
    isLoading,
    hasNextPage,
    loadNextPage,
    sendSms,
    isSending,
  };
};
