import { BaseDialog, FieldWrapper } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { useGenerateBrokerAcknowledgement } from '@/hooks/Applications/useGenerateBrokerAcknowledgement';
import { useGetBrokerAcknowledgementRecipients } from '@/hooks/Applications/useGetBrokerAcknowledgementRecipients';
import { useNotifications } from '@/providers';
import { EnablementEnumsSmsDocuments } from '@/types/enums';
import { formatPhoneWithPattern } from '@/utils';
import { Alert, MenuItem, Select, Stack, Typography } from '@mui/material';
import { startCase } from 'lodash';
import { useCallback, useMemo, useState } from 'react';

export const GenerateBrokerAcknowledgementDialog = ({ application }: { application?: string }) => {
  const [, close, isOpen] = useModal(Modal.GenerateBrokerAcknowledgementDialog);
  const [showActiveLink, setShowActiveLink] = useState<boolean>(true);
  const [selectedPerson, setSelectedPerson] = useState<string | null>(null);
  const { data: recipients } = useGetBrokerAcknowledgementRecipients(application, { enabled: !!application && isOpen });
  const { addNotification } = useNotifications();

  const {
    mutate: generateBrokerAcknowledgement,
    reset: resetGenerateBrokerAcknowledgement,
    isLoading: isGeneratingBrokerAcknowledgement,
    isError: generateBrokerAcknowledgementError,
  } = useGenerateBrokerAcknowledgement();

  const refreshState = useCallback(() => {
    setSelectedPerson(null);
    setShowActiveLink(true);
    resetGenerateBrokerAcknowledgement();
  }, [resetGenerateBrokerAcknowledgement]);

  const activeLink = useMemo(() => {
    const selectedRecipient = recipients?.find((recipient) => recipient.id === selectedPerson);
    const activeLink = selectedRecipient?.currentDocuments.find(
      (document) => document.type === EnablementEnumsSmsDocuments.BrokerAcknowledgement
    );

    return activeLink?.url;
  }, [selectedPerson, recipients]);

  const handleGenerateBrokerAcknowledgement = useCallback(async () => {
    setShowActiveLink(false);

    generateBrokerAcknowledgement(
      {
        application,
        person: selectedPerson ?? '',
      },
      {
        onSuccess: () => {
          refreshState();
          close();
        },
        onError: () => {
          addNotification({
            title: 'Failed to send broker acknowledgement.',
            severity: 'error',
          });
          refreshState();
          close();
        },
      }
    );
  }, [generateBrokerAcknowledgement, application, selectedPerson, close, refreshState, addNotification]);

  /**
   * This function primarily handles when all required fields are not set for a recipient.
   * It is done by checking which of the fields returned from the API are null.
   */
  const recipientLabel = useCallback((recipient: App.Enablement.Data.Responses.ContactInformationData) => {
    const fieldNamesWithNullValue = Object.entries(recipient)
      .filter((field) => !field[1])
      .map((field) => startCase(field[0]));

    if (fieldNamesWithNullValue.length === 1) {
      return `${recipient.name} - No ${fieldNamesWithNullValue[0]} Set`;
    }

    if (fieldNamesWithNullValue.length > 1) {
      const lastFieldName = fieldNamesWithNullValue.pop();

      return `${recipient.name} - No ${fieldNamesWithNullValue.join(', ')} or ${lastFieldName} Set`;
    }

    return `${recipient.name} - ${formatPhoneWithPattern(recipient.mobile)}`;
  }, []);

  const isDropdownOptionDisabled = useCallback((recipient: App.Enablement.Data.Responses.ContactInformationData) => {
    return !recipient.mobile || !recipient.email || !recipient.firstName || !recipient.lastName;
  }, []);

  const isGenerateButtonDisabled = useMemo(() => {
    return isGeneratingBrokerAcknowledgement || !selectedPerson;
  }, [isGeneratingBrokerAcknowledgement, selectedPerson]);

  return (
    <BaseDialog
      title="Send Broker Acknowledgement"
      titleProps={{
        variant: 'h6',
      }}
      primaryAction={{
        text: 'Send',
        onClick: handleGenerateBrokerAcknowledgement,
        buttonProps: {
          variant: 'text',
          color: 'primary',
          disabled: isGenerateButtonDisabled,
          loading: isGeneratingBrokerAcknowledgement,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: () => {
          refreshState();
          close();
        },
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={() => {
        refreshState();
        close();
      }}
      maxWidth={'md'}
    >
      <Stack spacing={1} mb={2}>
        <Typography color={'text.secondary'}>
          <strong>Applicants</strong> will receive a broker acknowledgement to sign.
        </Typography>
      </Stack>

      <FieldWrapper
        fieldId={'person'}
        label={'Select Person'}
        renderField={() => (
          <Select
            data-testid={'person'}
            onChange={(e) => {
              setSelectedPerson(e.target.value);
            }}
            value={selectedPerson || ''}
          >
            {recipients?.map((recipient) => (
              <MenuItem key={recipient.id} value={recipient.id} disabled={isDropdownOptionDisabled(recipient)}>
                {recipientLabel(recipient)}
              </MenuItem>
            ))}
          </Select>
        )}
      />

      {showActiveLink && activeLink && (
        <Stack spacing={1} mb={2}>
          <Typography>
            <strong>Active Link</strong>
          </Typography>
          <Typography color={'text.secondary'}>
            There is an existing link for the person selected that can be sent directly to the client for signing.
            <br />
            <Typography color={'info'}>{activeLink}</Typography>
          </Typography>
        </Stack>
      )}

      {generateBrokerAcknowledgementError && (
        <Alert severity={'error'}>
          <Typography variant={'body2'} fontWeight={400}>
            Failed to send document.
          </Typography>
        </Alert>
      )}
    </BaseDialog>
  );
};
