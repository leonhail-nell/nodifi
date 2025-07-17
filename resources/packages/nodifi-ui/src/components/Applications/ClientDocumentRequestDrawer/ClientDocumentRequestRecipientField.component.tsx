import {
  Autocomplete,
  createFilterOptions,
  FilterOptionsState,
  List,
  ListItem,
  TextField,
  Typography,
} from '@mui/material';
import { Children, cloneElement, isValidElement, useCallback, useMemo } from 'react';
import { Controller, useFormContext, useWatch } from 'react-hook-form';
import { ClientDocumentRequestFormSchemaType } from '../../../schemas';
import { ClientDocumentRequestSendToOptionsType } from '../../../types';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ClientDocumentRequestRecipientListItem } from './ClientDocumentRequestRecipientListItem.component';

export interface ClientDocumentRequestRecipientFieldProps {
  options: ClientDocumentRequestSendToOptionsType[];
  onChange: () => void;
}

export const ClientDocumentRequestRecipientField = ({
  options,
  onChange,
}: ClientDocumentRequestRecipientFieldProps) => {
  const {
    setValue,
    control,
    formState: { errors },
  } = useFormContext<ClientDocumentRequestFormSchemaType>();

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
        });
      }

      return filtered;
    };
  }, []);

  const handleChange = useCallback(() => {
    onChange();
  }, [onChange]);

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
          render={({ field: { ref, onChange, value, ...field } }) => (
            <Autocomplete
              id={id}
              freeSolo
              disableClearable
              groupBy={(option) => option.name}
              getOptionLabel={(option) => {
                if (typeof option === 'string') return option;
                return option.phone ? `${option.name} - ${option.phone}` : `${option.name} - ${option.email}`;
              }}
              onChange={(_, data) => {
                onChange(typeof data === 'string' ? data : data.id);
                setValue('isExternal', false);
                setValue('sendToPhone', typeof data !== 'string' && !!data.phone);
                handleChange();
              }}
              onInputChange={(_, inputValue, reason) => {
                if (reason === 'input') {
                  onChange(inputValue);
                  setValue('isExternal', true);
                  handleChange();
                }
              }}
              value={options?.find((o) => o.id === value && sendToPhoneValue === !!o.phone) ?? value}
              options={options ?? []}
              filterOptions={sendToFilterOptions}
              renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              renderOption={(props, option) => (
                <ClientDocumentRequestRecipientListItem
                  phone={option.phone}
                  email={option.email}
                  hasRequestsViaEmail={option.hasRequestsViaEmail}
                  hasRequestsViaPhone={option.hasRequestsViaPhone}
                  {...props}
                />
              )}
              renderGroup={(params) => (
                <List key={params.key} disablePadding>
                  <Typography color="text.secondary" pl={2}>
                    {params.group}
                  </Typography>
                  {Children.map(params.children, (child) =>
                    isValidElement(child) ? <ListItem disablePadding>{cloneElement(child)}</ListItem> : child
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
