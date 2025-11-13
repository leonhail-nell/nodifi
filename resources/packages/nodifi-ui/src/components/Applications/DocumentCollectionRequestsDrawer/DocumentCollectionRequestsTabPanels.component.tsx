import DeleteOutlined from '@mui/icons-material/Delete';
import PostAddOutlined from '@mui/icons-material/PostAddOutlined';
import TabPanel, { TabPanelProps } from '@mui/lab/TabPanel';
import {
  Button,
  Checkbox,
  Divider,
  FormControlLabel,
  IconButton,
  Stack,
  Switch,
  TextField,
  Typography,
} from '@mui/material';
import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { Controller, useFieldArray, useFormContext, useWatch } from 'react-hook-form';
import {
  DocumentCollectionEntityBankStatementsOptions,
  DocumentCollectionEntityIdentificationOptions,
  DocumentCollectionEntityIncomeOptions,
  DocumentCollectionIndividualBankStatementsOptions,
  DocumentCollectionIndividualIdentificationOptions,
  DocumentCollectionIndividualIncomeOptions,
} from '../../../constants';
import { DocumentCollectionRequestsFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { DocumentCollectionCheckBoxLabel } from './DocumentCollectionCheckBoxLabel.component';

interface DocumentCollectionRequestsTabPanelsProps extends TabPanelProps {
  index: number;
  title: string;
  showIdentificationDocuments: boolean;
  isBusiness?: boolean;
}

export const DocumentCollectionRequestsTabPanels = ({
  index,
  title,
  showIdentificationDocuments,
  isBusiness = false,
  ...rest
}: DocumentCollectionRequestsTabPanelsProps) => {
  const [showDescription, setShowDescription] = useState(false);

  const {
    register,
    control,
    formState: { errors },
  } = useFormContext<{ subjects: DocumentCollectionRequestsFormSchemaType['subjects'] }>();

  const [subjectsValue] = useWatch({
    control,
    name: ['subjects'],
  });

  const {
    fields: requestedDocumentsFields,
    append: appendCustomDocument,
    remove: removeCustomDocument,
  } = useFieldArray({
    control,
    name: `subjects.${index}.requestedDocuments`,
  });

  const IdentificationOptions = useMemo(
    () =>
      isBusiness ? DocumentCollectionEntityIdentificationOptions : DocumentCollectionIndividualIdentificationOptions,
    [isBusiness]
  );

  const IncomeOptions = useMemo(
    () => (isBusiness ? DocumentCollectionEntityIncomeOptions : DocumentCollectionIndividualIncomeOptions),
    [isBusiness]
  );

  const StatementsOptions = useMemo(
    () =>
      isBusiness ? DocumentCollectionEntityBankStatementsOptions : DocumentCollectionIndividualBankStatementsOptions,
    [isBusiness]
  );

  const handleAddCustomDocument = useCallback(() => {
    appendCustomDocument({
      name: '',
      type: DocumentCollectionEnumsDocumentType.Custom,
      description: '',
    });
  }, [appendCustomDocument]);

  const handleChange = useCallback(
    (isChecked: boolean, value: string) =>
      isChecked
        ? [...subjectsValue[index].requestedDocuments, { name: value, type: value }]
        : subjectsValue[index].requestedDocuments.filter((doc) => doc.type !== value),

    [subjectsValue, index]
  );

  return (
    <TabPanel sx={{ flex: 1, pt: 2 }} {...rest}>
      <Stack spacing={2}>
        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} spacing={2}>
          <Typography variant="h6">{title}</Typography>
          <Stack direction={'row'} spacing={2} alignItems={'center'}>
            <Typography variant="small">Show client facing descriptions</Typography>
            <Switch
              value={showDescription}
              checked={showDescription}
              onChange={() => setShowDescription(!showDescription)}
            />
          </Stack>
        </Stack>

        {showIdentificationDocuments && (
          <Stack spacing={1}>
            <Typography variant="body2">Identification</Typography>
            <LayoutGrid columnSpacing={1} breakPoints={{ xs: 12, sm: 6 }}>
              {IdentificationOptions.map((option) => (
                <FieldWrapper
                  label=""
                  key={option}
                  fieldId={`subjects.${index}.requestedDocuments`}
                  disableHelperText
                  renderField={() => (
                    <Controller
                      name={`subjects.${index}.requestedDocuments`}
                      control={control}
                      render={({ field: { onChange, ...field } }) => (
                        <FormControlLabel
                          label={
                            <DocumentCollectionCheckBoxLabel
                              option={option}
                              isBusiness={isBusiness}
                              showDescription={showDescription}
                            />
                          }
                          sx={{ px: 2 }}
                          control={
                            <Checkbox
                              {...field}
                              sx={{ alignSelf: 'flex-start' }}
                              onChange={(e, d) => onChange(handleChange(d, e.target.value))}
                              checked={!!subjectsValue[index]?.requestedDocuments?.find((doc) => doc.type === option)}
                              value={option}
                            />
                          }
                        />
                      )}
                    />
                  )}
                />
              ))}
            </LayoutGrid>
          </Stack>
        )}

        <Stack spacing={1}>
          <Typography variant="body2">Income</Typography>
          <LayoutGrid columnSpacing={1} breakPoints={{ xs: 12, sm: 6 }}>
            {IncomeOptions.map((option) => (
              <FieldWrapper
                label=""
                key={option}
                fieldId={`subjects.${index}.requestedDocuments`}
                disableHelperText
                renderField={() => (
                  <Controller
                    name={`subjects.${index}.requestedDocuments`}
                    control={control}
                    render={({ field: { onChange, ...field } }) => (
                      <FormControlLabel
                        label={
                          <DocumentCollectionCheckBoxLabel
                            option={option}
                            isBusiness={isBusiness}
                            showDescription={showDescription}
                          />
                        }
                        sx={{ px: 2 }}
                        control={
                          <Checkbox
                            {...field}
                            sx={{ alignSelf: 'flex-start' }}
                            onChange={(e, d) => onChange(handleChange(d, e.target.value))}
                            checked={!!subjectsValue[index]?.requestedDocuments?.find((doc) => doc.type === option)}
                            value={option}
                          />
                        }
                      />
                    )}
                  />
                )}
              />
            ))}
          </LayoutGrid>
        </Stack>
        <Stack spacing={1}>
          <Typography variant="body2">Statements</Typography>

          <Typography variant="small">
            If a client is unable to use the direct bank statements integration you are able to request a PDF copy of
            the bank statements and Centrelink, we recommend only using this option as a backup.
          </Typography>

          <LayoutGrid columnSpacing={1} breakPoints={{ xs: 12, sm: 6 }}>
            {StatementsOptions.map((option) => (
              <FieldWrapper
                label=""
                key={option}
                fieldId={`subjects.${index}.requestedDocuments`}
                disableHelperText
                renderField={() => (
                  <Controller
                    name={`subjects.${index}.requestedDocuments`}
                    control={control}
                    render={({ field: { onChange, ...field } }) => (
                      <FormControlLabel
                        label={
                          <DocumentCollectionCheckBoxLabel
                            option={option}
                            isBusiness={isBusiness}
                            showDescription={showDescription}
                          />
                        }
                        sx={{ px: 2 }}
                        control={
                          <Checkbox
                            {...field}
                            sx={{ alignSelf: 'flex-start' }}
                            onChange={(e, d) => onChange(handleChange(d, e.target.value))}
                            checked={!!subjectsValue[index]?.requestedDocuments?.find((doc) => doc.type === option)}
                            value={option}
                          />
                        }
                      />
                    )}
                  />
                )}
              />
            ))}
          </LayoutGrid>
        </Stack>
        <Typography variant="body2">Custom Documents</Typography>
        <LayoutGrid columnSpacing={2} breakPoints={{ sm: 12, md: 6 }}>
          <Typography color="textSecondary">
            Create additional custom documents to collect. <br /> <br />
            Please include a clear title and description with instructions for the document as these are shown to the
            client when they upload files.
          </Typography>
          <Stack spacing={2}>
            {requestedDocumentsFields.map((document, customIndex) =>
              document.type === DocumentCollectionEnumsDocumentType.Custom ? (
                <>
                  <Stack direction={'row'} spacing={1} key={customIndex}>
                    <Stack spacing={2} flex={1}>
                      <FieldWrapper
                        fieldId={'document'}
                        label={''}
                        error={!!errors?.subjects?.[index]?.requestedDocuments?.[customIndex]?.name}
                        disableHelperText={!errors?.subjects?.[index]?.requestedDocuments?.[customIndex]?.name}
                        errorMessage={errors?.subjects?.[index]?.requestedDocuments?.[customIndex]?.name?.message}
                        renderField={(error) => (
                          <TextField
                            placeholder="Document"
                            {...register(`subjects.${index}.requestedDocuments.${customIndex}.name`)}
                            error={error}
                          />
                        )}
                      />
                      <FieldWrapper
                        fieldId={'description'}
                        label={''}
                        disableHelperText
                        renderField={() => (
                          <TextField
                            placeholder="Description"
                            {...register(`subjects.${index}.requestedDocuments.${customIndex}.description`)}
                            multiline
                            rows={2}
                          />
                        )}
                      />
                    </Stack>
                    <Stack>
                      <IconButton onClick={() => removeCustomDocument(customIndex)} size="large">
                        <DeleteOutlined color={'error'} />
                      </IconButton>
                    </Stack>
                  </Stack>
                  <Divider />
                </>
              ) : null
            )}
            <Stack alignItems={'flex-end'}>
              <Button variant="light" startIcon={<PostAddOutlined />} onClick={handleAddCustomDocument}>
                Document
              </Button>
            </Stack>
          </Stack>
        </LayoutGrid>
      </Stack>
    </TabPanel>
  );
};
