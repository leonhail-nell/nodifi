import { NodifiEnumKindsBusiness, type TypeOfNodifiEnumKindsBusiness } from '@nodifi/types';
import { inject, type InjectionKey } from 'vue';

export function unwrap<T>(data: T | T[], defaultData: T): T {
  if (Array.isArray(data)) {
    return data[0] ?? defaultData;
  }

  return data;
}

export function injectStrict<T>(key: InjectionKey<T> | string, fallback?: T) {
  const resolved = inject(key, fallback);
  if (!resolved) {
    throw new Error(`Could not resolve ${key.toString()}`);
  }

  return resolved;
}

export function isCompany(kindId?: string): boolean {
  return [
    NodifiEnumKindsBusiness.Business,
    NodifiEnumKindsBusiness.Company,
    NodifiEnumKindsBusiness.Partnership,
    NodifiEnumKindsBusiness.Trust,
  ].includes(kindId as TypeOfNodifiEnumKindsBusiness);
}
