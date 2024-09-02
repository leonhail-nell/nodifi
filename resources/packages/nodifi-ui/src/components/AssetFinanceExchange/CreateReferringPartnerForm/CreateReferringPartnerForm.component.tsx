import { LayoutGrid } from '@/components/common';
import { FieldWrapper } from '@/components/Forms';
import { CreateReferringPartnerFormSchemaType } from '@/schemas';
import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

export interface CreateReferringPartnerFormProps {
  groupListData: App.Data.Groups.GroupListData[];
  groupsFetching: boolean;
  referrersList: App.ReferralHubs.Data.Responses.ReferrerData[];
}

export const CreateReferringPartnerForm = ({
  groupListData,
  groupsFetching = false,
  referrersList,
}: CreateReferringPartnerFormProps) => {
  const {
    control,
    setValue,
    formState: { errors },
  } = useFormContext<{ createReferringPartnerForm: CreateReferringPartnerFormSchemaType }>();

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Referring Partner</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }} columnSpacing={3} rowSpacing={2}>
        <FieldWrapper
          fieldId={'groupId'}
          label={'Referring Partner'}
          error={!!errors?.createReferringPartnerForm?.groupId}
          errorMessage={errors?.createReferringPartnerForm?.groupId?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'createReferringPartnerForm.groupId'}
              render={({ field: { value, onChange, ref, ...field } }) => (
                <Autocomplete
                  id={id}
                  options={groupListData}
                  loading={groupsFetching}
                  getOptionLabel={(option) => option.name}
                  isOptionEqualToValue={(option, value) => option.id === value.id}
                  value={groupListData.find((hub) => hub.id === value) ?? null}
                  autoSelect={false}
                  onChange={(_, selected) => {
                    onChange(selected?.id);
                    setValue('createReferringPartnerForm.referredById', '');
                  }}
                  {...field}
                  renderInput={(params) => <TextField {...params} inputRef={ref} error={error} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'referredById'}
          label={'Referring Person'}
          error={!!errors?.createReferringPartnerForm?.referredById}
          errorMessage={errors?.createReferringPartnerForm?.referredById?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'createReferringPartnerForm.referredById'}
              render={({ field: { value, onChange, ref, ...field } }) => (
                <Autocomplete
                  id={id}
                  options={referrersList}
                  getOptionLabel={(option) => `${option.name} - ${option.email}`}
                  isOptionEqualToValue={(option, value) => option.id === value.id}
                  value={referrersList.find((referrer) => referrer.id === value) ?? null}
                  autoSelect={false}
                  onChange={(_, selected) => onChange(selected?.id)}
                  {...field}
                  renderInput={(params) => <TextField {...params} inputRef={ref} error={error} />}
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
