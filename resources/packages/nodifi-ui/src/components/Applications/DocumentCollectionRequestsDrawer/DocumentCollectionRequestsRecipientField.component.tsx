import { Autocomplete, createFilterOptions, FilterOptionsState, List, TextField, Typography } from '@mui/material';
import { Children, cloneElement, isValidElement, useMemo } from 'react';
import { Controller, useFormContext, useWatch } from 'react-hook-form';
import { DocumentCollectionRequestsFormSchemaType } from '../../../schemas';
import { ClientDocumentRequestSendToOptionsType } from '../../../types';
import { isValidAustralianMobileNumber } from '../../../utils';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { DocumentCollectionRequestsRecipientListItem } from './DocumentCollectionRequestsRecipientListItem.component';

export interface DocumentCollectionRequestsRecipientFieldProps {
  options: ClientDocumentRequestSendToOptionsType[];
  onChange: () => void;
}

export const DocumentCollectionRequestsRecipientField = ({
  options,
  onChange,
}: DocumentCollectionRequestsRecipientFieldProps) => {
  const {
    setValue,
    control,
    formState: { errors },
  } = useFormContext<DocumentCollectionRequestsFormSchemaType>();

  const [sendToPhoneValue] = useWatch({
    control,
    name: ['sendToPhone'],
  });

  const sendToFilterOptions = useMemo(() => {
    const defaultFilter = createFilterOptions<ClientDocumentRequestSendToOptionsType>();
    return (
      options: ClientDocumentRequestSendToOptionsType[],
      params: FilterOptionsState<ClientDocumentRequestSendToOptionsType>
    ) => {
      const filtered = defaultFilter(options, params);

      if (filtered.length === 0 && params.inputValue !== '') {
        filtered.push({
          id: params.inputValue,
          name: `Send to "${params.inputValue}"`,
          isExternal: true,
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
                handleChange(typeof data === 'string' ? data : data.id);
                setValue('isExternal', false);
                setValue('sendToPhone', typeof data !== 'string' && !!data.phone);
                onChange();
              }}
              onInputChange={(_, inputValue, reason) => {
                if (reason === 'input') {
                  handleChange(inputValue);
                  setValue('isExternal', true);
                  setValue('sendToPhone', isValidAustralianMobileNumber(inputValue));
                  onChange();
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
                  hasRequestsViaEmail={option.hasRequestsViaEmail}
                  hasRequestsViaPhone={option.hasRequestsViaPhone}
                />
              )}
              renderGroup={(params) => (
                <List key={params.key} disablePadding>
                  <Typography color="text.secondary" pl={2}>
                    {params.group}
                  </Typography>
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
