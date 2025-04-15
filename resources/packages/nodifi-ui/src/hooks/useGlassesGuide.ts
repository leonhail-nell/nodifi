import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useGlassesGuideYears = () => {
  const { client } = useHttpClientContext();

  return useQuery<string[]>({
    queryKey: ['glass-guide', 'years'],
    queryFn: () => {
      return client.get('/glass-guide/years');
    },
  });
};

export const useGlassesGuideManufacturers = (year: string | null) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.GlassGuide.ManufacturerData[]>({
    queryKey: ['glass-guide', 'manufacturers', year],
    queryFn: () => {
      return client.get('/glass-guide/manufacturers', {
        year,
      });
    },
    enabled: !!year,
  });
};

export const useGlassesGuideModels = (year: string | null, manufacturer: string | null) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.GlassGuide.ModelData[]>({
    queryKey: ['glass-guide', 'models', year, manufacturer],
    queryFn: () => {
      return client.get('/glass-guide/models', {
        year,
        manufacturer,
      });
    },
    enabled: !!year && !!manufacturer,
  });
};

export const useGlassesGuideVariants = (year: string | null, manufacturer: string | null, model: string | null) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.GlassGuide.VariantData[]>({
    queryKey: ['glass-guide', 'variants', year, manufacturer, model],
    queryFn: () => {
      return client.get('/glass-guide/variants', {
        year,
        manufacturer,
        model,
      });
    },
    enabled: !!year && !!manufacturer && !!model,
  });
};

export const useGlassesGuideAutoDetails = (
  year: string | null,
  manufacturer?: string | null,
  model?: string | null,
  variant?: string | null
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.GlassGuide.AutoDetailsData[]>({
    queryKey: ['glass-guide', 'auto-details', year, manufacturer, model, variant],
    queryFn: () => {
      return client.get('/glass-guide/auto-details', {
        year,
        manufacturer,
        model,
        variant,
      });
    },
    enabled: !!year && !!manufacturer && !!model,
  });
};

export const useGlassesGuideVehicleSpec = (nvic?: string | null) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.GlassGuide.AutoDetailsSpecificationData>({
    queryKey: ['glass-guide', 'vehicle-specification', nvic],
    queryFn: () => {
      return client.get('/glass-guide/vehicle-specification', {
        nvic,
      });
    },
    enabled: !!nvic,
    keepPreviousData: true,
  });
};

export const useGlassesGuideKilometerAdjustment = (
  nvic?: string | null,
  averagekm?: number | null,
  actualkm?: number | null
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.GlassGuide.KilometersAdjustmentData>({
    queryKey: ['glass-guide', 'kilometer-adjustment', nvic, averagekm, actualkm],
    queryFn: () => {
      return client.get('/glass-guide/kilometer-adjustment', {
        nvic,
        averagekm,
        actualkm,
      });
    },
    enabled: !!nvic,
    retry: 3,
  });
};
