import LinkIcon from '@mui/icons-material/Link';
import {
  Autocomplete,
  createFilterOptions,
  FilterOptionsState,
  List,
  Stack,
  TextField,
  Typography,
} from '@mui/material';
import { isValidAustralianMobileNumber } from '@nodifi/utils';
import { Children, cloneElement, isValidElement, useMemo } from 'react';
import { Controller, useFormContext, useWatch } from 'react-hook-form';
import { DocumentCollectionRequestsFormSchemaType } from '../../../schemas';
import { DocumentCollectionSendToOptionsType } from '../../../types';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { DocumentCollectionRequestsRecipientListItem } from './DocumentCollectionRequestsRecipientListItem.component';

interface DocumentCollectionRequestsRecipientFieldProps {
  options: DocumentCollectionSendToOptionsType[];
}

export const DocumentCollectionRequestsRecipientField = ({
  options,
}: DocumentCollectionRequestsRecipientFieldProps) => {
  const {
    setValue,
    control,
    formState: { errors },
  } = useFormContext<DocumentCollectionRequestsFormSchemaType>();

  const [sendToPhoneValue, subjectsValue] = useWatch({
    control,
    name: ['sendToPhone', 'subjects'],
  });

  const sendToFilterOptions = useMemo(() => {
    const defaultFilter = createFilterOptions<DocumentCollectionSendToOptionsType>();
    return (
      options: DocumentCollectionSendToOptionsType[],
      params: FilterOptionsState<DocumentCollectionSendToOptionsType>
    ) => {
      const filtered = defaultFilter(options, params);

      if (filtered.length === 0 && params.inputValue !== '') {
        filtered.push({
          id: params.inputValue,
          name: `Send to "${params.inputValue}"`,
          isExternal: true,
          existingRequest: null,
          hasRequestsViaEmail: false,
          hasRequestsViaPhone: false,
        });
      }

      return filtered;
    };
  }, []);

  return (
    <FieldWrapper
      fieldId={'recipient'}
      label={'Send To'}
      error={!!errors.recipient}
      errorMessage={errors.recipient?.message}
      renderField={(error, id) => (
        <Controller
          control={control}
          name={'recipient'}
          render={({ field: { ref, onChange: handleChange, value, ...field } }) => (
            <Autocomplete
              id={id}
              freeSolo
              forcePopupIcon
              disableClearable
              groupBy={(option) => option.name}
              getOptionLabel={(option) => {
                if (typeof option === 'string') return option;
                return option.phone ? `${option.name} - ${option.phone}` : `${option.name} - ${option.email}`;
              }}
              onChange={(_, data) => {
                const isPreviousRecipient = typeof data !== 'string';

                handleChange(isPreviousRecipient ? data.id : data);
                setValue('isExternal', isPreviousRecipient && data.name === 'Other' && data.existingRequest === null);
                setValue('sendToPhone', isPreviousRecipient && !!data.phone);

                if (isPreviousRecipient && !!data.existingRequest) {
                  subjectsValue.forEach((subject, index) => {
                    const existingSubject = data.existingRequest?.subjects.find((s) => s.id === subject.id);
                    setValue(
                      `subjects.${index}.requestedDocuments`,
                      existingSubject ? existingSubject.requestedDocuments : []
                    );
                  });
                } else {
                  subjectsValue.forEach((_, index) => {
                    setValue(`subjects.${index}.requestedDocuments`, []);
                  });
                }
              }}
              onInputChange={(_, inputValue, reason) => {
                if (reason === 'input') {
                  handleChange(inputValue);
                  setValue('isExternal', true);
                  setValue('sendToPhone', isValidAustralianMobileNumber(inputValue));
                }
              }}
              value={options?.find((o) => o.id === value && sendToPhoneValue === !!o.phone) ?? value}
              options={options ?? []}
              getOptionDisabled={(option) => !option.email && !option.phone}
              filterOptions={sendToFilterOptions}
              renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              renderOption={(props, option) => (
                <DocumentCollectionRequestsRecipientListItem
                  phone={option.phone}
                  email={option.email}
                  isExternal={option.isExternal}
                  {...props}
                  hasRequestsViaEmail={option.hasRequestsViaEmail && option.name === 'Other'}
                  hasRequestsViaPhone={option.hasRequestsViaPhone && option.name === 'Other'}
                />
              )}
              renderGroup={(params) => (
                <List key={params.key} disablePadding>
                  <Stack direction={'row'} gap={1} alignItems={'center'} pl={2}>
                    <Typography color={'text.secondary'}>{params.group}</Typography>
                    {params.group !== 'Other' &&
                      !params.group.includes('Send to ') &&
                      (options[params.key].hasRequestsViaPhone || options[params.key].hasRequestsViaEmail) && (
                        <LinkIcon color={'primary'} fontSize={'small'} />
                      )}
                  </Stack>
                  {Children.map(params.children, (child) =>
                    isValidElement(child) ? <List disablePadding>{cloneElement(child)}</List> : child
                  )}
                </List>
              )}
            />
          )}
        />
      )}
    />
  );
};
