import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, TextField } from '@mui/material';
import { EnumsLeadsSource, TypeOfEnumsLeadsSource } from '@nodifi/types';
import { getServerError } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { Controller, useForm, useWatch } from 'react-hook-form';
import { BaseDrawerSizes, leadSourceOptions, Modal } from '../../../constants';
import { useIntroducerGroups, useIntroducerUsers, useModal, useUpdateDealIntroducer } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { setIntroducerSchema, SetIntroducerSchemaType } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { LayoutGrid } from '../LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../LayoutGrid/LayoutGridItem';

export const SetIntroducerDrawer = ({
  application,
  introducerData,
}: {
  application?: string;
  introducerData?: App.Data.Applications.IntroducerDetailsData | null;
}) => {
  const { addNotification } = useNotifications();
  const [, close, isOpen] = useModal(Modal.SetIntroducerDrawer);
  const { mutate: updateDealIntroducer, isPending: isUpdatingIntroducer } = useUpdateDealIntroducer();

  const methods = useForm<SetIntroducerSchemaType>({
    mode: 'onBlur',
    resolver: zodResolver(setIntroducerSchema),
    defaultValues: {
      leadSource: null,
      introducerGroupId: null,
      introducerUserId: null,
      introducerSupportUserId: null,
    },
    ...(isOpen && {
      values: {
        leadSource: introducerData?.leadSource ?? null,
        introducerGroupId: introducerData?.organisation?.id ?? null,
        introducerUserId: introducerData?.introducer?.id ?? null,
        introducerSupportUserId: introducerData?.introducerSupport?.id ?? null,
      },
    }),
  });

  const {
    handleSubmit,
    control,
    reset,
    setValue,
    formState: { errors },
  } = methods;

  const leadSource = useWatch({ control, name: 'leadSource' });
  const introducerGroupId = useWatch({ control, name: 'introducerGroupId' });

  const isAfxSource = useMemo(() => leadSource === EnumsLeadsSource.ReferralAssetFinanceExchange, [leadSource]);
  const showIntroducerFields = useMemo(
    () => leadSource === EnumsLeadsSource.ReferralPrivateIntroducer || isAfxSource,
    [leadSource, isAfxSource]
  );

  const { data: introducerGroups } = useIntroducerGroups({
    enabled: showIntroducerFields && isOpen,
  });

  const { data: introducers } = useIntroducerUsers({
    groupId: introducerGroupId,
  });

  const filteredIntroducerGroups = useMemo(
    () => introducerGroups?.filter((g) => (isAfxSource ? g.isAfx : !g.isAfx)) ?? [],
    [introducerGroups, isAfxSource]
  );

  const introducerUsers = useMemo(() => introducers?.filter((i) => i.isIntroducer) ?? [], [introducers]);
  const introducerSupportUsers = useMemo(() => introducers?.filter((i) => i.isIntroducerSupport) ?? [], [introducers]);

  const handleClose = useCallback(() => {
    close();
    reset({
      leadSource: introducerData?.leadSource ?? null,
      introducerGroupId: introducerData?.organisation?.id ?? null,
      introducerUserId: introducerData?.introducer?.id ?? null,
      introducerSupportUserId: introducerData?.introducerSupport?.id ?? null,
    });
  }, [close, reset, introducerData]);

  const handleSave = useCallback(() => {
    handleSubmit((data) => {
      if (!application) {
        return;
      }

      updateDealIntroducer(
        { application, data },
        {
          onSuccess: () => {
            addNotification({
              title: 'Introducer updated successfully',
              severity: 'success',
            });
            handleClose();
          },
          onError: (error) => {
            addNotification({
              title: getServerError(error),
              severity: 'error',
            });
          },
        }
      );
    })();
  }, [application, handleClose, handleSubmit, updateDealIntroducer, addNotification]);

  return (
    <BaseDrawer
      open={isOpen}
      title="Set Introducer"
      onClose={handleClose}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
      }}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          loading: isUpdatingIntroducer,
        },
      }}
      disableContentPadding
      size={BaseDrawerSizes.sm}
    >
      <LayoutGrid container columnSpacing={2} paddingX={3} breakPoints={{ xs: 12 }}>
        <FieldWrapper
          fieldId="leadSource"
          label="Source"
          error={!!errors.leadSource}
          errorMessage={errors.leadSource?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name="leadSource"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  getOptionLabel={(option) => option.label}
                  onChange={(_, data) => {
                    onChange((data?.value as TypeOfEnumsLeadsSource) ?? null);
                    setValue('introducerGroupId', null);
                    setValue('introducerUserId', null);
                    setValue('introducerSupportUserId', null);
                  }}
                  value={leadSourceOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, val) => option.value === val?.value}
                  options={leadSourceOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
        {showIntroducerFields && (
          <>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId="introducerGroupId"
                label="Introducer Organisation"
                error={!!errors?.introducerGroupId}
                errorMessage={errors?.introducerGroupId?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name="introducerGroupId"
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        noOptionsText="No introducer contacts for this organisation."
                        getOptionLabel={(option) => option.name ?? ''}
                        onChange={(_, data) => onChange(data?.groupId ?? null)}
                        value={filteredIntroducerGroups?.find((o) => o.groupId === value) ?? null}
                        isOptionEqualToValue={(option, val) => option.groupId === val?.groupId}
                        options={filteredIntroducerGroups}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId="introducerUserId"
                label="Introducer Contact"
                error={!!errors?.introducerUserId}
                errorMessage={errors?.introducerUserId?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name="introducerUserId"
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        disabled={!introducerGroupId}
                        getOptionLabel={(option) => option.name ?? ''}
                        onChange={(_, data) => onChange(data?.userId ?? null)}
                        value={
                          introducerUsers?.find(
                            (c: App.Crm.Deals.Data.Responses.IntroducerUserData) => c.userId === value
                          ) ?? null
                        }
                        isOptionEqualToValue={(option, val) => option.userId === val?.userId}
                        options={introducerUsers ?? []}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId="introducerSupportUserId"
                label="Introducer Support"
                error={!!errors?.introducerSupportUserId}
                errorMessage={errors?.introducerSupportUserId?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name="introducerSupportUserId"
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        disabled={!introducerGroupId}
                        getOptionLabel={(option) => option.name ?? ''}
                        onChange={(_, data) => onChange(data?.userId ?? null)}
                        value={
                          introducerSupportUsers?.find(
                            (c: App.Crm.Deals.Data.Responses.IntroducerUserData) => c.userId === value
                          ) ?? null
                        }
                        isOptionEqualToValue={(option, val) => option.userId === val?.userId}
                        options={introducerSupportUsers ?? []}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
          </>
        )}
      </LayoutGrid>
    </BaseDrawer>
  );
};
