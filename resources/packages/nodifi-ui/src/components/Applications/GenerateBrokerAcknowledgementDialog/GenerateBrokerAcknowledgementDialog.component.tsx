import { BaseDialog, FieldWrapper } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { useGenerateBrokerAcknowledgement } from '@/hooks/Applications/useGenerateBrokerAcknowledgement';
import { useGetBrokerAcknowledgementRecipients } from '@/hooks/Applications/useGetBrokerAcknowledgementRecipients';
import { useNotifications } from '@/providers';
import { formatPhoneWithPattern } from '@/utils';
import { Alert, MenuItem, Select, Typography } from '@mui/material';
import { startCase } from 'lodash';
import { useCallback, useMemo, useState } from 'react';

export const GenerateBrokerAcknowledgementDialog = ({ application }: { application?: string }) => {
  const [, close, isOpen] = useModal(Modal.GenerateBrokerAcknowledgementDialog);
  const [selectedPerson, setSelectedPerson] = useState<string | null>(null);
  const { data: recipients } = useGetBrokerAcknowledgementRecipients(application, { enabled: !!application && isOpen });
  const { addNotification } = useNotifications();

  const {
    mutate: generateBrokerAcknowledgement,
    isLoading: isGeneratingBrokerAcknowledgement,
    isError: generateBrokerAcknowledgementError,
  } = useGenerateBrokerAcknowledgement();

  const handleGenerateBrokerAcknowledgement = useCallback(async () => {
    generateBrokerAcknowledgement(
      {
        application,
        person: selectedPerson ?? '',
      },
      {
        onSuccess: () => {
          setSelectedPerson(null);
          close();
        },
        onError: () => {
          addNotification({
            title: 'Failed to generate broker acknowledgement.',
            severity: 'error',
          });
          setSelectedPerson(null);
          close();
        },
      }
    );
  }, [addNotification, application, close, selectedPerson, generateBrokerAcknowledgement]);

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
      title="Generate Broker Acknowledgement"
      titleProps={{
        variant: 'h6',
      }}
      primaryAction={{
        text: 'Generate',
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
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={close}
      maxWidth={'md'}
    >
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

      {generateBrokerAcknowledgementError && (
        <Alert severity={'error'}>
          <Typography variant={'body2'} fontWeight={400}>
            Failed to generate document.
          </Typography>
        </Alert>
      )}
    </BaseDialog>
  );
};
