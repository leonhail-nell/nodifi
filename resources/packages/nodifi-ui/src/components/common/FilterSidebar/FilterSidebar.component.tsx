import FilterListOffIcon from '@mui/icons-material/FilterListOff';
import { IconButton, Stack, Tooltip, Typography, useMediaQuery } from '@mui/material';
import { useCallback, useEffect, useLayoutEffect, useMemo } from 'react';
import { FieldError, FieldErrors, FieldValues, useForm } from 'react-hook-form';
import { useBlocker, useSearchParams } from 'react-router';
import { EasingValue } from '../../../constants';
import { FilterDynamicOptions, FilterLoadingStates, FilterSidebarConfig } from '../../../types';
import { Motion } from '../Motion';
import { FilterField } from './FilterField.component';

interface FilterSidebarProps<TFieldValues extends FieldValues = FieldValues> {
  config: FilterSidebarConfig;
  isOpen: boolean;
  onOpenChange: (open: boolean) => void;
  errors?: FieldErrors<TFieldValues>;
  dynamicOptions?: FilterDynamicOptions;
  isLoading?: FilterLoadingStates;
}

const FILTER_SIDEBAR_WIDTH = 380;

export const FilterSidebar = <TFieldValues extends FieldValues = FieldValues>({
  config,
  isOpen,
  onOpenChange,
  errors: externalErrors,
  dynamicOptions,
  isLoading,
}: FilterSidebarProps<TFieldValues>) => {
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));
  const [searchParams, setSearchParams] = useSearchParams();

  // Initialize form with values from URL
  const defaultValues = useMemo(() => {
    const values: Record<string, string | string[] | boolean> = {};

    config.fields.forEach((field) => {
      if (field.type === 'autocomplete' && field.multiple) {
        values[field.id] = searchParams.getAll(field.id);
      } else if (field.type === 'dateRange') {
        values[field.fromId] = searchParams.get(field.fromId) || '';
        values[field.toId] = searchParams.get(field.toId) || '';
      } else if (field.type === 'checkbox') {
        values[field.id] = searchParams.get(field.id) === 'true';
      } else {
        values[field.id] = searchParams.get(field.id) || '';
      }
    });

    return values;
  }, [config.fields, searchParams]);

  const {
    control,
    watch,
    reset,
    formState: { errors },
  } = useForm({
    defaultValues,
    mode: 'onChange',
    errors: externalErrors,
  });

  // Watch all fields and sync to URL
  useEffect(() => {
    const subscription = watch((value, { name }) => {
      if (!name) return;

      setSearchParams((prev) => {
        const next = new URLSearchParams(prev);
        const fieldValue = value[name];

        // Handle different field types
        if (Array.isArray(fieldValue)) {
          // Multi-select autocomplete
          next.delete(name);
          if (fieldValue.length > 0) {
            fieldValue.forEach((v) => {
              if (v) next.append(name, String(v));
            });
          }
        } else if (typeof fieldValue === 'boolean') {
          // Checkbox
          if (fieldValue) {
            next.set(name, 'true');
          } else {
            next.delete(name);
          }
        } else if (fieldValue) {
          // Single value (string)
          next.set(name, fieldValue);
        } else {
          // Empty value - remove from URL
          next.delete(name);
        }

        // Reset to first page on filter change
        next.set('page', '1');

        return next;
      });
    });

    return () => subscription.unsubscribe();
  }, [watch, setSearchParams]);

  useBlocker(({ currentLocation, nextLocation }) => {
    if (!isLargeOrLarger && currentLocation.pathname !== nextLocation.pathname) {
      onOpenChange(false);
    }

    return false;
  });

  useLayoutEffect(() => {
    if (isLargeOrLarger) {
      onOpenChange(true);
    }
  }, [isLargeOrLarger, onOpenChange]);

  const handleClearFilters = useCallback(() => {
    const emptyValues: Record<string, string | string[] | boolean> = {};

    config.fields.forEach((field) => {
      if (field.type === 'autocomplete' && field.multiple) {
        emptyValues[field.id] = [];
      } else if (field.type === 'dateRange') {
        emptyValues[field.fromId] = '';
        emptyValues[field.toId] = '';
      } else if (field.type === 'checkbox') {
        emptyValues[field.id] = false;
      } else {
        emptyValues[field.id] = '';
      }
    });

    reset(emptyValues);
    setSearchParams((prev) => {
      const next = new URLSearchParams();
      const search = prev.get('search');
      if (search) next.set('search', search);
      return next;
    });
  }, [reset, setSearchParams, config.fields]);

  return (
    <>
      {!isLargeOrLarger && (
        <Motion
          type={'fade'}
          value={1}
          animate={isOpen}
          initial={{ opacity: 0 }}
          style={{ position: 'fixed', zIndex: 4 }}
        >
          <Stack
            component={'div'}
            sx={{
              position: 'fixed',
              width: '100%',
              height: '100%',
              backgroundColor: 'rgba(0,0,0,0.5)',
              pointerEvents: isOpen ? 'auto' : 'none',
              zIndex: 1,
            }}
            onClick={() => onOpenChange(false)}
          />
        </Motion>
      )}

      <Motion
        key={'filter-sidebar-stretch'}
        type={'stretch'}
        value={FILTER_SIDEBAR_WIDTH}
        ease={EasingValue.Default}
        animate={isOpen}
        initial={{ width: 0 }}
        style={{
          position: isLargeOrLarger ? 'relative' : 'fixed',
          zIndex: 5,
          minWidth: isOpen ? FILTER_SIDEBAR_WIDTH : 0,
        }}
      >
        <Stack
          direction={'row'}
          sx={{
            height: '100%',
            position: 'fixed',
            right: 0,
            width: 0,
            background: '#fff',
            transition: 'width 0.1s ease-in-out',
          }}
        >
          <Motion
            key={'filter-sidebar-slide'}
            type={'slide'}
            value={isOpen ? FILTER_SIDEBAR_WIDTH : 0}
            direction={'left'}
            ease={EasingValue.Default}
            animate={isOpen}
            initial={{ x: '0px' }}
          >
            <Stack
              direction={'column'}
              sx={(theme) => ({
                marginLeft: isLargeOrLarger ? 0 : 'auto',
                position: 'relative',
                height: '100%',
                width: '100%',
                minWidth: FILTER_SIDEBAR_WIDTH,
                backgroundColor: theme.palette.background.paper,
                borderLeft: '1px solid',
                borderColor: theme.palette.grey[300],
              })}
            >
              <Stack
                direction={'row'}
                alignItems={'center'}
                justifyContent={'space-between'}
                paddingTop={2}
                paddingX={2}
              >
                <Typography variant={'h2'}>{config.title}</Typography>

                <Tooltip title="Clear Filters" placement="top">
                  <IconButton onClick={handleClearFilters}>
                    <FilterListOffIcon />
                  </IconButton>
                </Tooltip>
              </Stack>

              <Stack p={2} spacing={1} flexGrow={1} overflow={'auto'}>
                {config.fields.map((field) => (
                  <FilterField
                    key={field.id}
                    field={field}
                    control={control}
                    error={errors[field.id] as FieldError}
                    dynamicOptions={dynamicOptions?.[field.id]}
                    isLoading={isLoading?.[field.id]}
                  />
                ))}
              </Stack>
            </Stack>
          </Motion>
        </Stack>
      </Motion>
    </>
  );
};
