import { Alert, Divider, List, Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { DocumentOptionsCommercial, DocumentOptionsConsumer, Modal, SendByOptions } from '../../constants';
import { useModal } from '../../hooks';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { CheckButton } from '../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../Forms/CheckButtonField/CheckButtonField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { SendDocumentsIndividualDetails } from './SendDocumentsIndividualDetails.component';

export interface SendDocumentsDialogProps {
  application: App.Data.Applications.ApplicationData;
  people: App.Enablement.Data.IndividualDetailsData[];
  onSubmit: (data: { documents: string[]; sendBy: string[]; individuals: string[] }) => void;
}

export const SendDocumentsDialog = ({ application, people, onSubmit }: SendDocumentsDialogProps) => {
  const [, close, isOpen] = useModal(Modal.EnablementSendDocumentsDialog);

  const methods = useForm<{ documents: string[]; sendBy: string[]; individuals: string[] }>({
    defaultValues: {
      documents: [],
      sendBy: [],
      individuals: [],
    },
  });

  const { handleSubmit, setValue, control, getValues, watch } = methods;

  const selectedIndividuals = watch('individuals');
  const selectedDocuments = watch('documents');
  const selectedSendBy = watch('sendBy');

  const handleSelectIndividual = useCallback(
    (id: string) => {
      const currentIndex = getValues('individuals').indexOf(id);
      const newChecked = [...getValues('individuals')];

      if (currentIndex === -1) {
        newChecked.push(id);
      } else {
        newChecked.splice(currentIndex, 1);
      }

      setValue('individuals', newChecked);
    },
    [getValues, setValue]
  );

  const documentOptions = useMemo(
    () =>
      application.isCommercial ? Object.values(DocumentOptionsCommercial) : Object.values(DocumentOptionsConsumer),
    [application.isCommercial]
  );

  return (
    <BaseDialog
      title={'Send Documents'}
      titleProps={{
        variant: 'h2',
      }}
      primaryAction={{
        text: 'Submit',
        onClick: () => handleSubmit(onSubmit, (errors) => console.error('Form errors: ', errors))(),
        buttonProps: {
          variant: 'contained',
          color: 'primary',
          disabled: !(selectedDocuments.length && selectedSendBy.length && selectedIndividuals.length),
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
      maxWidth="md"
      PaperProps={{ sx: { width: 680 } }}
    >
      <Stack sx={{ pb: 2 }}>
        <Stack direction={'row'} spacing={4} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant="body2" pb={2} sx={{ width: '20%' }}>
            Documents
          </Typography>
          <FieldWrapper
            label=""
            fieldId="documents"
            renderField={() => (
              <CheckButtonField control={control} name={'documents'}>
                {documentOptions.map((docs) => (
                  <CheckButton fullWidth key={docs} title={docs} value={docs} />
                ))}
              </CheckButtonField>
            )}
          />
        </Stack>
        <Stack direction={'row'} spacing={4} alignItems={'center'} justifyContent={'space-between'}>
          <Typography variant="body2" pb={2} sx={{ width: '20%' }} noWrap>
            Send By
          </Typography>
          <FieldWrapper
            label=""
            fieldId="sendBy"
            renderField={() => (
              <CheckButtonField control={control} name={'sendBy'}>
                {Object.values(SendByOptions).map((docs) => (
                  <CheckButton fullWidth key={docs} title={docs} value={docs} />
                ))}
              </CheckButtonField>
            )}
          />
        </Stack>
        {!(selectedDocuments.length && selectedSendBy.length && selectedIndividuals.length) && (
          <Alert severity="error">
            <Typography variant="body2">Please select a document, method and individual to send it.</Typography>
          </Alert>
        )}
      </Stack>
      <Stack sx={{ mx: -3, maxHeight: 'calc(100vh - 500px)', overflow: 'auto' }}>
        <List sx={{ width: '100%', bgcolor: 'background.paper' }} component={'div'}>
          <Divider />
          {people.map((person) => {
            return (
              <SendDocumentsIndividualDetails
                key={person.id}
                individual={person}
                checked={!!selectedIndividuals.find((individual) => individual === person.id)}
                onChange={handleSelectIndividual}
              />
            );
          })}
        </List>
      </Stack>
    </BaseDialog>
  );
};
