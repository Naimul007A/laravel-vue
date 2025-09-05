export type FieldType =
    | 'text'
    | 'number'
    | 'email'
    | 'password'
    | 'textarea'
    | 'select'
    | 'checkbox'
    | 'date'
    | 'datetime-local'
    | 'time'
    | 'file'

export interface SelectOption<T = string | number | boolean> {
    label: string
    value: T
}

export interface FieldDefinition<TValue = any> {
    key: string
    label?: string
    type?: FieldType
    required?: boolean
    placeholder?: string
    options?: SelectOption[]
    props?: Record<string, any>
    defaultValue?: TValue
    show_type?: string
    multiple?: boolean
    // Layout controls
    wrapperClass?: string
    fullWidth?: boolean
    colSpan?: number
}
export interface CreateBoxProps {
    title?: string
    submitLabel?: string
    cardClass?: string
    gridClass?: string
    fields?: FieldDefinition[]
    form?: Record<string, any>
    errors?: Record<string, string>
    fullWidth?: boolean
}
